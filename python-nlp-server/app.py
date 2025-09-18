#app.py
from flask import Flask, request, jsonify
from flask_cors import CORS
import re
import string
import pandas as pd
import numpy as np
from Sastrawi.Stemmer.StemmerFactory import StemmerFactory
from Sastrawi.StopWordRemover.StopWordRemoverFactory import StopWordRemoverFactory
import pickle
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.naive_bayes import MultinomialNB
from sklearn.svm import LinearSVC
from sklearn.ensemble import VotingClassifier
from sklearn.model_selection import train_test_split, GridSearchCV
from sklearn.metrics import classification_report, confusion_matrix, accuracy_score
from sklearn.pipeline import Pipeline

import json
import os
import logging
from datetime import datetime

logging.basicConfig(
    level=logging.INFO,
    format='%(asctime)s - %(name)s - %(levelname)s - %(message)s',
    filename='nlp_server.log',
    filemode='a'
)
logger = logging.getLogger(__name__)

app = Flask(__name__)
CORS(app)

@app.after_request
def after_request(response):
    response.headers.add('Access-Control-Allow-Origin', '*')
    response.headers.add('Access-Control-Allow-Headers', 'Content-Type,Authorization')
    response.headers.add('Access-Control-Allow-Methods', 'GET,PUT,POST,DELETE,OPTIONS')
    return response

factory = StemmerFactory()
stemmer = factory.create_stemmer()

stopword_factory = StopWordRemoverFactory()
stopword_remover = stopword_factory.create_stop_word_remover()

custom_stopwords = ['yang', 'dengan', 'untuk', 'dan', 'di', 'ke', 'dari', 'pada', 'dalam', 'secara', 'adalah']
knowledge_base = {
    "surat_keterangan_tidak_mampu": {
        "kriteria_layak": [
            "Warga yang memiliki penghasilan di bawah standar upah minimum regional (UMR)",
            "Keluarga prasejahtera atau keluarga sejahtera 1",
            "Tidak memiliki pekerjaan tetap atau penghasilan tidak menentu",
            "Tidak memiliki aset berupa tanah, rumah, atau kendaraan yang bernilai tinggi",
            "Memiliki tanggungan keluarga yang banyak (lebih dari 3 orang)",
            "Penerima bantuan sosial pemerintah (PKH, BPNT, dll)",
            "Kondisi rumah tidak layak huni atau masih mengontrak/menumpang",
            "Tidak mampu membayar biaya pendidikan, kesehatan, atau kebutuhan dasar lainnya"
        ],
        "syarat_dokumen": [
            "Fotocopy KTP pemohon yang masih berlaku",
            "Fotocopy Kartu Keluarga (KK)",
            "Surat pengantar dari RT/RW setempat",
            "Surat keterangan penghasilan dari tempat kerja (jika bekerja)",
            "Surat keterangan tidak bekerja (jika tidak bekerja)",
            "Pas foto 3x4 sebanyak 2 lembar",
            "Fotocopy rekening listrik terakhir (jika ada)"
        ],
        "keperluan_umum": [
            "Pengajuan beasiswa pendidikan",
            "Keringanan biaya rumah sakit/pengobatan",
            "Pengajuan bantuan sosial pemerintah",
            "Keringanan biaya sekolah anak",
            "Bantuan modal usaha kecil",
            "Pengajuan BPJS Kesehatan gratis",
            "Bantuan program pemerintah lainnya"
        ]
    },
    "surat_pindah": {
        "syarat_dokumen": [
            "Fotocopy KTP pemohon yang masih berlaku",
            "Fotocopy Kartu Keluarga (KK) asli",
            "Surat pengantar dari RT/RW setempat",
            "Surat keterangan kerja/sekolah di tempat tujuan (jika ada)",
            "Fotocopy surat nikah (untuk yang sudah menikah)",
            "Fotocopy akta kelahiran anak (jika membawa anak)",
            "Pas foto 3x4 sebanyak 2 lembar"
        ],
        "alasan_valid": [
            "Pekerjaan - pindah karena mendapat pekerjaan baru",
            "Pendidikan - melanjutkan sekolah/kuliah di tempat lain",
            "Keamanan - karena kondisi tidak aman di tempat asal",
            "Kesehatan - membutuhkan pengobatan di tempat lain",
            "Perumahan - mendapat rumah baru atau mengikuti program relokasi",
            "Keluarga - ikut anggota keluarga atau karena pernikahan",
            "Lainnya - dengan alasan yang dapat dipertanggungjawabkan"
        ]
    },
    "surat_pengantar": {
        "jenis_keperluan": [
            "Pembuatan KTP baru atau penggantian",
            "Pembuatan Kartu Keluarga baru",
            "Pengajuan SKCK (Surat Keterangan Catatan Kepolisian)",
            "Pembuatan SIM (Surat Ijin Mengemudi)",
            "Melamar pekerjaan",
            "Pembukaan rekening bank",
            "Pengajuan paspor",
            "Pendaftaran nikah di KUA",
            "Pembuatan akta kelahiran",
            "Pendaftaran sekolah/kuliah",
            "Pengajuan kredit bank",
            "Keperluan hukum lainnya"
        ],
        "syarat_dokumen": [
            "Fotocopy KTP yang masih berlaku",
            "Fotocopy Kartu Keluarga (KK)",
            "Surat pengantar dari RT/RW setempat",
            "Pas foto 3x4 sebanyak 2 lembar"
        ]
    },
    "informasi_umum": {
        "jam_pelayanan": "Senin - Jumat: 08.00 - 15.00 WIB, Sabtu: 08.00 - 12.00 WIB",
        "biaya_layanan": "Semua layanan surat keterangan di Desa Cikedokan GRATIS",
        "waktu_proses": {
            "surat_pengantar": "1-2 hari kerja",
            "surat_tidak_mampu": "2-3 hari kerja",
            "surat_pindah": "3-5 hari kerja"
        },
        "lokasi_pelayanan": "Kantor Desa Cikedokan, Jl. Raya Desa Cikedokan",
        "contact_info": "Telepon: (0251) 123456, Email: desacikedokan@example.com"
    }
}
intents = {
    "salam": [
        "halo saya", "hai saya", "selamat pagi saya", "selamat siang saya",
        "selamat malam saya", "perkenalkan saya", "nama saya",
        "halo saya butuh", "hai saya butuh", "halo saya mau", "hai saya mau",
        "halo saya perlu", "hai saya perlu", "saya butuh surat", "saya mau surat",
        "saya perlu surat", "butuh bantuan surat", "mau bikin surat",
        "halo", "hai", "selamat pagi", "selamat siang", "selamat malam",
        "assalamualaikum", "permisi", "hey", "hi", "pagi", "siang", "malam",
        "shalom", "salam", "apa kabar", "hallo", "hello", "helo", "oi",
        "tolong halo", "mau halo", "saya mau halo", "butuh halo", "perlu halo",
        "halo ya", "halo segera", "halo hari ini", "halo dong", "halo sekarang",
        "halo admin", "halo desa", "halo pak", "halo bu", "halo kak",
        "hi admin", "hai admin", "selamat pagi admin", "selamat siang admin",
        "assalamualaikum pak", "permisi bu", "assalamualaikum min",
        "alo admin", "hai admin desa", "selamat datang", "met pagi admin",
        "met siang admin", "halo admin desa", "halo pak/bu", "hi salam kenal",
        "salam sejahtera", "morning", "good morning", "good afternoon",
        "good evening", "alo alo", "masih online?", "apakah layanan masih buka?",
        "masih ada admin?", "dengan admin desa?", "ini dengan bot desa ya?",
        "bot desa?", "apakah ini chatbot desa?", "chatbot tolong",
        "mohon bantuannya", "boleh minta bantuan?", "mohon info",
        "bisa bantu info?", "halo min", "hi min", "siang min", "malam min",
        "pagi kak", "sore kak", "malam pak", "pagi bu", "sore min",
        "apakah saya bisa minta bantuan", "mohon bantuan admin",
        "boleh minta tolong", "bisa bantu saya", "dengan admin desa",
        "ingin bertanya", "mau tanya", "bot bisa bantu", "admin bisa bantu",
        "punten", "mangga", "sampurasun", "wilujeng enjing", "sugeng enjang",
        "sugeng rawuh", "sugeng sonten", "monggo", "nuwun sewu", "kulo nuwun",
        "selamat bertugas", "selamat beraktivitas", "selamat pagi desa",
        "salam hormat", "salam hangat", "dengan hormat", "desa cikedokan",
    ],

    "terima_kasih": [
        "terima kasih", "makasih", "thanks", "thank you", "thx", "tq", "tks",
        "terimakasih", "makasi", "makasih ya", "terima kasih ya", "thank",
        "thanks ya", "trims", "maturnuwun", "suwun", "matur nuwun", "nuhun",
        "hatur nuhun",
        "terima kasih banyak", "makasih banyak", "terima kasih atas bantuannya",
        "makasih bantuannya", "thanks for your help", "thank you for your help",
        "terimakasih sudah membantu", "terima kasih telah membantu",
        "makasih infonya", "terimakasih informasinya", "trims banget",
        "makasih banget", "thank you so much", "thanks a lot", "terima kasih pak",
        "makasih pak", "terima kasih bu", "makasih bu", "terima kasih admin",
        "makasih min", "terima kasih banyak atas bantuannya",
        "sangat berterima kasih", "sungguh berterima kasih", "banyak terima kasih",
        "makasih banyak ya", "terima kasih banyak ya", "thank you banget",
        "terima kasih sekali", "thank you for the help", "terima kasih sudah dibantu",
        "makasih sudah dibantu", "terima kasih untuk bantuannya",
        "maturnuwun sanget", "matur suwun", "suwun banget", "terima kasih kak",
        "maturnuwun pak", "hatur thank you", "makasih infonya sangat membantu",
        "terima kasih atas kesediaan waktu dan tenaganya", "terima kasih banyak min",
        "terima kasih banyak desa cikedokan", "terima kasih atas layanannya",
        "makasih layanannya bagus", "terima kasih responsnya cepat",
        "makasih prosesnya tidak ribet", "thank you servicenya bagus",
    ],

    "batal": [
        "batal", "batalkan", "cancel", "tidak jadi", "gak jadi", "ga jadi",
        "nggak jadi", "ngga jadi", "tidak", "stop", "hentikan", "kembali",
        "back", "mundur", "keluar", "exit", "tidak usah", "gak usah", "ga usah",
        "nggak usah", "ngga usah",
        "tolong batalkan", "saya mau batalkan", "ingin batalkan", "saya batal",
        "mohon dibatalkan", "minta batal", "batal saja", "batalkan saja",
        "cancel saja", "tidak jadi mengajukan", "gak jadi mengajukan",
        "batal pengajuan", "batalkan pengajuan", "hentikan proses",
        "stop prosesnya", "tolong hentikan", "kembali ke menu utama",
        "kembali ke menu awal", "mundur ke langkah sebelumnya", "batal deh",
        "ga usah jadi", "gak usah diterusin", "tidak usah dilanjutkan",
        "stop pengisian formulir", "batalkan formulir", "batal semua",
        "tidak jadi mengurus", "ga jadi bikin surat", "mau batalin",
        "ingin membatalkan pengajuan", "urungkan niatnya", "cancel aja deh",
        "cancel dong", "batalin pengajuan saya", "saya batalkan",
        "tidak perlu diproses", "jangan dilanjutkan", "jangan diproses",
        "saya gak jadi mengajukan", "saya ingin cancel", "saya back ke menu",
        "saya mau kembali", "batalkan proses", "hapus pengajuan saya",
        "tolong jangan dilanjutkan", "please cancel", "cancel my request",
    ],

    "tidak_ada": [
        "tidak ada", "tidak", "tidak perlu", "cukup", "sudah cukup", "sudah",
        "tidak terima kasih", "ga ada", "gak ada", "tidak ada lagi", "udah",
        "nggak ada", "ngga ada", "tidak usah", "gak usah", "udah itu aja",
        "cukup sekian", "itu saja", "itu aja", "tidak ada lainnya",
        "tidak butuh lagi",
        "tidak ada lagi", "sudah tidak ada", "tidak ada yang lain",
        "cukup itu saja", "cukup sampai sini", "sudah cukup itu saja",
        "sudah selesai semua", "selesai", "sudah itu aja", "gak ada lagi",
        "gak perlu lagi", "tidak butuh hal lain", "cukup segitu saja",
        "sampai disitu saja", "cukup sampai disitu", "tidak ada pertanyaan lagi",
        "tidak ada yang ingin ditanyakan", "sudah cukup jelas", "sudah paham",
        "tidak ada kebutuhan lain", "tidak perlu hal lain",
        "itu saja yang dibutuhkan", "hanya itu saja", "cuma itu", "segitu aja",
        "itu aja dulu", "nanti kalau butuh lagi", "kalau butuh akan hubungi lagi",
        "untuk saat ini cukup", "tidak ada pertanyaan", "tidak ada tambahan",
        "tidak ada keluhan", "cukup sampai disini", "hanya itu",
        "sudah tidak ada lagi", "ga ada lagi yang dibutuhkan",
        "saya rasa sudah cukup", "sementara itu saja", "cukup sekian info",
        "sudah cukup informasinya", "tidak perlu tambahan", "tidak ada hal lain",
        "saat ini sudah cukup", "begitu saja dulu", "sampai disini dulu", "ga jadi ya", "ngga jadi", "ga",
    ],

    "surat_pindah": [
        "surat pindah", "pindah", "keterangan pindah", "mau pindah",
        "buat surat pindah", "ajukan surat pindah", "pindah rumah",
        "pindah alamat", "bikin surat pindah", "butuh surat pindah",
        "surat untuk pindah", "minta surat pindah", "perlu surat pindah",
        "cara membuat surat pindah", "prosedur pindah", "syarat pindah",
        "dokumen pindah", "pindahan", "relokasi", "surat keterangan pindah",
        "pindah domisili", "pindah ktp", "pindah kk", "saya mau pindah",
        "pindah tempat tinggal", "berencana pindah", "akan pindah",
        "rencananya pindah",
        "keluarga saya mau pindah", "prosedur pindah alamat", "syarat urus pindah",
        "dokumen untuk pindah domisili", "berkas untuk pindah KTP",
        "persyaratan pindah KK", "biaya pembuatan surat pindah",
        "lama proses surat pindah", "surat pindah ke luar kota",
        "pindah ke luar daerah", "pindah ke luar provinsi", "pindah antar desa",
        "pindah antar kecamatan", "pindah antar kabupaten", "pindah rumah",
        "pindah karena kerja", "pindah karena nikah", "pindah ikut suami",
        "pindah KK", "formulir pindah penduduk", "formulir kepindahan",
        "berkas mutasi penduduk", "mutasi penduduk", "surat keterangan pindah domisili",
        "surat keterangan pindah desa", "surat pindah antar provinsi",
        "surat pindah dalam kota", "proses kepindahan penduduk", "alur pindah KTP",
        "prosedur pindah KK", "persyaratan pindah alamat", "mengurus kepindahan",
        "pelayanan pindah penduduk", "administrasi pindah", "perubahan domisili",
        "perubahan alamat penduduk", "pengajuan pindah alamat", "surat pindah desa",
        "pindah alamat KTP", "perpindahan penduduk", "pindah daerah",
    ],

    "surat_miskin": [
        "surat miskin", "surat keterangan miskin", "keterangan tidak mampu",
        "surat tidak mampu", "sktm", "surat keterangan tidak mampu",
        "minta surat miskin", "buat surat miskin", "butuh surat tidak mampu",
        "perlu surat keterangan tidak mampu", "keterangan miskin",
        "surat keterangan ekonomi lemah", "bantuan sosial", "beasiswa",
        "keringanan biaya", "surat keterangan kurang mampu",
        "dokumen tidak mampu", "bukti tidak mampu", "tidak mampu bayar",
        "beasiswa anak", "bantuan biaya sekolah", "bantuan pendidikan",
        "surat keterangan kurang mampu", "surat kurang mampu", "pengurusan bpjs",
        "surat miskin buat beasiswa", "saya miskin", "keluarga miskin",
        "keluarga prasejahtera", "keluarga tidak mampu", "ekonomi sulit",
        "cara membuat SKTM", "syarat membuat surat tidak mampu",
        "dokumen SKTM untuk beasiswa", "persyaratan SKTM untuk BPJS",
        "SKTM untuk sekolah", "SKTM untuk rumah sakit", "SKTM untuk bantuan sosial",
        "SKTM untuk bantuan pendidikan", "SKTM untuk keringanan biaya",
        "cara urus surat keterangan tidak mampu", "prosedur pembuatan SKTM",
        "berkas untuk surat miskin", "biaya pengurusan SKTM",
        "waktu pembuatan surat tidak mampu", "pengajuan SKTM untuk kuliah",
        "surat keterangan untuk KIP", "surat keterangan untuk KIS",
        "pengajuan keringanan biaya", "pengajuan bantuan pendidikan",
        "surat keterangan prasejahtera untuk bantuan", "SKTM untuk anak sekolah",
        "proses pembuatan surat ekonomi lemah", "surat keterangan penghasilan rendah",
        "bantuan dengan SKTM", "persyaratan surat ekonomi lemah",
        "surat pernyataan tidak mampu", "verifikasi SKTM", "alur pembuatan SKTM",
        "formulir surat tidak mampu", "pengajuan surat prasejahtera",
    ],

    "surat_pengantar": [
        "surat pengantar", "pengantar", "keterangan pengantar",
        "minta surat pengantar", "buat surat pengantar", "butuh surat pengantar",
        "perlu surat pengantar", "bikin surat pengantar", "surat keterangan",
        "surat untuk pengantar", "dokumen pengantar", "surat pengajuan",
        "surat rekomendasi", "referensi", "keterangan desa",
        "saya butuh pengantar", "surat pengantar untuk", "pengantar ke",
        "rekomendasi dari desa", "keterangan dari desa", "surat keterangan desa",
        "pengantar melamar kerja", "pengantar ke polisi", "pengantar untuk bank",
        "pengantar ktp", "pengantar kk", "pengantar nikah", "pengantar akta",
        "cara membuat surat pengantar", "syarat surat pengantar",
        "dokumen untuk pengantar", "pengantar untuk KTP", "pengantar untuk KK",
        "pengantar untuk melamar kerja", "pengantar untuk bank", "pengantar SKCK",
        "pengantar untuk SIM", "pengantar untuk nikah", "pengantar untuk akta",
        "pengantar untuk BPJS", "pengantar untuk paspor", "pengantar untuk usaha",
        "pengantar untuk beasiswa", "surat keterangan penduduk",
        "surat keterangan warga", "surat keterangan dari RT", "surat keterangan RT RW",
        "surat rekomendasi desa", "surat keterangan domisili",
        "pengantar untuk pembuatan rekening", "proses pembuatan surat pengantar",
        "biaya pembuatan surat pengantar", "lama pembuatan surat pengantar",
        "persyaratan surat pengantar desa", "alur pembuatan surat pengantar",
        "formulir surat pengantar", "pengajuan surat rekomendasi",
        "surat pengantar dari kelurahan", "surat pengantar dari desa",
    ],

    "cek_status": [
        "status", "cek surat", "cek status", "status surat", "surat saya",
        "progress surat", "gimana surat saya", "apakah surat sudah jadi",
        "sudah selesai belum", "cek progres", "lihat status", "tracking",
        "lacak surat", "posisi surat", "informasi surat", "pemrosesan surat",
        "surat sudah jadi", "kapan surat selesai", "proses surat",
        "nomor antrian", "sudah sampai mana", "sudah jadi belum", "sudah diproses",
        "bagaimana dengan surat saya", "surat saya sudah jadi", "cek nomor",
        "trace surat", "nomer surat", "nomor surat", "antrian saya",
        "surat saya nomor", "cek surat nomor", "surat dengan nomor",
        "nomor", "antrian", "cek antrian",
        "bagaimana status surat saya", "surat saya sudah sampai mana",
        "tracking status surat", "cek nomor antrian DESA-", "cek status nomor DESA-",
        "progress pengajuan DESA-", "posisi surat DESA-", "lacak pengajuan DESA-",
        "surat dengan nomor DESA-", "status surat dengan kode DESA-",
        "kapan surat saya jadi", "apakah sudah bisa diambil", "sudah diproses belum",
        "sudah ditandatangani belum", "dimana posisi dokumen saya",
        "siapa yang menangani surat saya", "cek progress pembuatan surat",
        "tracking nomor pengajuan", "status antrian dengan nomor",
        "cek status pengajuan", "lacak surat dengan nomor", "surat saya dengan nomor",
        "pengajuan saya sampai mana", "apakah surat saya sudah disetujui",
        "surat saya masih diproses?", "pengajuan DESA- sudah selesai belum",
        "berapa lama lagi surat jadi", "kapan bisa diambil surat saya",
        "jam berapa pengambilan surat", "dimana bisa mengambil surat",
        "bagaimana perkembangan surat saya", "mau lihat status surat",
    ],

    "faq_sktm": [
        "kriteria surat tidak mampu", "syarat surat tidak mampu", "siapa yang bisa buat sktm",
        "kriteria sktm", "syarat sktm", "siapa layak sktm", "kriteria warga tidak mampu",
        "kriteria keluarga miskin", "syarat keluarga tidak mampu", "siapa yang berhak sktm",
        "kriteria mendapat surat miskin", "syarat dapat surat tidak mampu",
        "keperluan surat tidak mampu", "fungsi sktm", "kegunaan surat tidak mampu",
        "sktm untuk apa", "surat tidak mampu untuk apa", "manfaat sktm",
        "dokumen surat tidak mampu", "berkas sktm", "persyaratan sktm",
        "siapa saja yang boleh mengajukan sktm", "kriteria ekonomi tidak mampu",
        "standar keluarga miskin", "ukuran keluarga tidak mampu", "batasan penghasilan sktm",
        "syarat penghasilan surat tidak mampu", "kriteria prasejahtera",
        "siapa yang termasuk keluarga prasejahtera", "kriteria keluarga sejahtera 1",
        "standar kemiskinan untuk sktm", "batas penghasilan untuk sktm",
        "bagaimana cara menentukan layak sktm", "gimana cara tahu bisa dapat sktm",
        "apakah saya berhak mendapat sktm", "ciri-ciri keluarga yang layak dapat sktm",
        "tanda-tanda keluarga tidak mampu", "karakteristik keluarga miskin untuk sktm",
        "indikator kemiskinan untuk sktm", "parameter keluarga tidak mampu",
        "ukuran ekonomi lemah untuk sktm", "batas minimal penghasilan sktm",
        "penghasilan berapa untuk dapat sktm", "berapa tanggungan keluarga untuk sktm",
        "kondisi rumah seperti apa untuk sktm", "aset apa saja yang tidak boleh dimiliki",
        "syarat bantuan sosial untuk sktm", "kategori penerima pkh untuk sktm",
        "jenis pekerjaan yang memenuhi syarat sktm", "status kerja untuk sktm",
        "penghasilan tidak tetap untuk sktm", "buruh harian dapat sktm",
        "pedagang kecil bisa sktm", "tukang ojek layak sktm", "ibu rumah tangga dapat sktm",
        "pengangguran berhak sktm", "pensiunan dengan gaji kecil dapat sktm",
        "kegunaan sktm untuk beasiswa kuliah", "manfaat sktm untuk anak sekolah",
        "fungsi sktm untuk bantuan kesehatan", "kegunaan sktm untuk modal usaha",
        "manfaat sktm untuk kredit usaha rakyat", "fungsi sktm untuk program pemerintah",
        "berkas fotocopy untuk sktm", "dokumen asli yang perlu dibawa",
        "surat keterangan kerja untuk sktm", "bukti penghasilan untuk sktm",
        "surat dari rt rw untuk sktm", "foto untuk persyaratan sktm",
        "rekening listrik untuk sktm", "kartu keluarga untuk sktm",
        "ktp untuk persyaratan sktm", "surat nikah untuk sktm",
    ],

    "faq_pindah": [
    "syarat surat pindah", "dokumen surat pindah", "berkas pindah domisili",
    "persyaratan pindah", "alasan pindah yang valid", "alasan sah untuk pindah",
    "jenis pindah", "klasifikasi pindah", "kategori pindah domisili",
    "pindah antar desa", "pindah antar kota", "pindah antar provinsi",
    "fotocopy apa untuk pindah", "dokumen pindah keluarga",
    "alasan kerja untuk pindah", "alasan pendidikan untuk pindah domisili",
    "alasan kesehatan untuk pindah", "alasan keamanan untuk pindah",
    "alasan keluarga untuk pindah", "alasan pernikahan untuk pindah",
    "pindah karena mengikuti suami", "pindah karena dapat pekerjaan baru",
    "pindah karena sekolah anak", "pindah karena kuliah",
    "pindah karena rumah dijual", "pindah karena kontrak habis",
    "pindah karena beli rumah baru", "pindah karena relokasi",
    "pindah karena program pemerintah", "alasan lain yang bisa diterima",
    "berkas ktp untuk pindah", "kartu keluarga untuk pindah",
    "surat pengantar rt rw untuk pindah", "surat keterangan kerja untuk pindah",
    "surat keterangan sekolah untuk pindah", "akta nikah untuk pindah",
    "akta kelahiran anak untuk pindah", "foto untuk pindah domisili",
    "persyaratan pindah satu keluarga", "dokumen pindah kepala keluarga",
    "berkas pindah anggota keluarga", "syarat pindah dalam satu kota",
    "persyaratan pindah antar kota", "dokumen pindah antar provinsi",
    "berkas pindah ke jakarta", "syarat pindah ke bandung",
    "persyaratan pindah ke surabaya", "dokumen pindah ke daerah",
    "cara mengurus surat pindah", "prosedur pindah domisili", "langkah mengajukan pindah",
    "waktu proses surat pindah", "berapa lama urus pindah", "biaya surat pindah",
    "tarif pindah domisili", "gratis atau bayar pindah", "formulir pindah domisili",
    "blanko surat pindah", "form aplikasi pindah", "tempat mengurus pindah",
    "dimana urus surat pindah", "kantor kelurahan untuk pindah", "dinas kependudukan pindah",
    "dukcapil untuk pindah", "jam operasional urus pindah", "hari kerja pindah domisili",
    "pindah karena cerai", "pindah karena pisah rumah", "pindah karena tsunami",
    "pindah karena bencana alam", "pindah karena kebakaran", "pindah karena penggusuran",
    "pindah karena program transmigrasi", "pindah karena tugas dinas", "pindah karena mutasi",
    "pindah karena pensiun", "pindah karena mengikuti istri", "pindah karena adopsi anak",
    "pindah karena waris rumah", "pindah karena hibah tanah", "pindah karena sengketa tanah",
    "ijazah untuk pindah", "rapor anak untuk pindah", "surat baptis untuk pindah",
    "surat kematian untuk pindah", "sertifikat tanah untuk pindah", "pbb untuk pindah",
    "rekening listrik untuk pindah", "tagihan air untuk pindah", "kontrak sewa untuk pindah",
    "surat kuasa untuk pindah", "surat pernyataan untuk pindah", "materai untuk pindah",
    "pindah ke luar negeri", "pindah ke luar kota", "pindah dalam provinsi",
    "pindah lintas provinsi", "pindah antar kabupaten", "pindah antar kelurahan",
    "pindah dari desa ke kota", "pindah dari kota ke desa", "pindah ke ibu kota",
    "pindah ke kota besar", "pindah ke daerah terpencil", "pindah ke pulau lain",

    "pindah untuk single parent", "pindah untuk janda", "pindah untuk duda",
    "pindah untuk mahasiswa", "pindah untuk pelajar", "pindah untuk lansia",
    "pindah untuk bayi baru lahir", "pindah untuk anak yatim", "pindah untuk disabilitas",
    "pindah untuk TNI", "pindah untuk polri", "pindah untuk pns",
    "pindah untuk karyawan swasta", "pindah untuk wirausaha", "pindah untuk pensiunan"
],

    "faq_pengantar": [
        "surat pengantar untuk apa", "kegunaan surat pengantar", "fungsi surat pengantar",
        "pengantar bisa untuk apa", "surat pengantar keperluan apa",
        "pengantar ktp", "pengantar kk", "pengantar skck", "pengantar sim",
        "syarat surat pengantar", "dokumen surat pengantar", "berkas pengantar",
        "manfaat surat pengantar desa", "fungsi surat pengantar dari rt rw",
        "kegunaan surat rekomendasi desa", "surat pengantar untuk melamar kerja",
        "pengantar untuk buka rekening bank", "surat pengantar untuk paspor",
        "pengantar untuk daftar nikah", "surat pengantar untuk akta kelahiran",
        "pengantar untuk daftar sekolah", "surat pengantar untuk kuliah",
        "pengantar untuk kredit bank", "surat pengantar untuk usaha",
        "pengantar untuk izin usaha", "surat pengantar untuk koperasi",
        "pengantar untuk asuransi", "surat pengantar untuk pengadilan",
        "pengantar untuk notaris", "surat pengantar untuk lelang",
        "berkas ktp untuk pengantar", "kartu keluarga untuk pengantar",
        "surat rt rw untuk pengantar", "foto untuk surat pengantar",
        "persyaratan membuat pengantar", "dokumen yang diperlukan pengantar",
        "syarat bikin surat pengantar", "berkas untuk surat rekomendasi",
        "dokumen surat keterangan desa", "persyaratan surat keterangan warga",
        "syarat surat keterangan penduduk", "berkas surat keterangan domisili",
        "dokumen pengantar dari kelurahan", "persyaratan pengantar dari desa",
        "pengantar untuk bpjs", "surat pengantar bpjs kesehatan", "pengantar bpjs ketenagakerjaan",
        "pengantar untuk jamkesmas", "surat pengantar untuk kartu indonesia sehat",
        "pengantar untuk kartu indonesia pintar", "surat pengantar untuk pkh",
        "pengantar untuk bantuan sosial", "surat pengantar untuk blt",
        "pengantar untuk raskin", "surat pengantar untuk beras sejahtera",
        "pengantar untuk program keluarga harapan", "surat pengantar untuk kur",
        "pengantar untuk kredit usaha rakyat", "surat pengantar untuk modal usaha",
        "pengantar untuk koperasi simpan pinjam", "surat pengantar untuk bank",
        "pengantar untuk bri", "pengantar untuk bni", "pengantar untuk mandiri",
        "pengantar untuk btn", "surat pengantar untuk pegadaian",
        "pengantar untuk asuransi jiwa", "surat pengantar untuk asuransi kesehatan",
        "pengantar untuk takaful", "surat pengantar untuk prudential",
        "pengantar untuk cpns", "surat pengantar untuk pns", "pengantar untuk polri",
        "surat pengantar untuk tni", "pengantar untuk guru", "surat pengantar untuk dosen",
        "pengantar untuk perawat", "surat pengantar untuk bidan", "pengantar untuk dokter",
        "pengantar untuk honorer", "surat pengantar untuk kontrak kerja",
        "pengantar untuk magang", "surat pengantar untuk pkl", "pengantar untuk ojt",
        "surat pengantar untuk training", "pengantar untuk kursus", "surat pengantar untuk workshop",
        "pengantar untuk sd", "surat pengantar untuk smp", "pengantar untuk sma",
        "surat pengantar untuk smk", "pengantar untuk ma", "surat pengantar untuk mi",
        "pengantar untuk pondok", "surat pengantar untuk pesantren", "pengantar untuk kuliah",
        "surat pengantar untuk universitas", "pengantar untuk institut", "surat pengantar untuk akademi",
        "pengantar untuk politeknik", "surat pengantar untuk stikes", "pengantar untuk stkip",
        "pengantar untuk scholarship", "surat pengantar untuk beasiswa bidikmisi",
        "pengantar untuk beasiswa prestasi", "surat pengantar untuk beasiswa penelitian",
        "pengantar untuk kepolisian", "surat pengantar untuk polsek", "pengantar untuk polres",
        "surat pengantar untuk kejaksaan", "pengantar untuk pengadilan negeri",
        "surat pengantar untuk pengadilan agama", "pengantar untuk mahkamah agung",
        "surat pengantar untuk bpn", "pengantar untuk pertanahan", "surat pengantar untuk sertifikat",
        "pengantar untuk imb", "surat pengantar untuk izin mendirikan bangunan",
        "pengantar untuk ho", "surat pengantar untuk izin ho", "pengantar untuk siup",
        "surat pengantar untuk tdp", "pengantar untuk npwp", "surat pengantar untuk pajak",
        "pengantar untuk iuran bpjs", "surat pengantar untuk dispensasi",
        "pengantar untuk rumah sakit", "surat pengantar untuk rs", "pengantar untuk puskesmas",
        "surat pengantar untuk klinik", "pengantar untuk praktek dokter", "surat pengantar untuk operasi",
        "pengantar untuk rawat inap", "surat pengantar untuk rujukan", "pengantar untuk specialist",
        "surat pengantar untuk konsultasi", "pengantar untuk medical check up", "surat pengantar untuk mcu",
        "pengantar untuk cv", "surat pengantar untuk pt", "pengantar untuk firma",
        "surat pengantar untuk ud", "pengantar untuk toko", "surat pengantar untuk warung",
        "pengantar untuk kedai", "surat pengantar untuk cafe", "pengantar untuk restoran",
        "pengantar untuk bengkel", "surat pengantar untuk salon", "pengantar untuk barbershop",
        "pengantar untuk laundry", "surat pengantar untuk fotocopy", "pengantar untuk konveksi",
        "apa saja syarat pengantar", "dokumen apa untuk pengantar", "berkas apa saja pengantar",
        "persyaratan lengkap pengantar", "requirement surat pengantar", "kelengkapan pengantar",
        "administrasi surat pengantar", "prosedur bikin pengantar", "cara mengurus pengantar",
        "langkah-langkah buat pengantar", "alur pembuatan pengantar", "tahapan bikin pengantar",
        "proses membuat surat pengantar", "mekanisme pengantar", "sistem pengantar",
    ],
    "faq_umum": [
        "jam buka", "jam pelayanan", "jam operasional", "kapan buka", "buka jam berapa",
        "biaya surat", "tarif surat", "ongkos surat", "bayar berapa", "gratis tidak",
        "berapa lama proses", "kapan selesai", "berapa hari jadi", "waktu pembuatan",
        "alamat kantor desa", "lokasi desa", "dimana kantornya", "alamat lengkap",
        "jam kerja desa cikedokan", "jadwal pelayanan desa", "waktu buka kantor desa",
        "kapan tutup kantor desa", "hari apa saja buka", "libur hari apa",
        "sabtu buka tidak", "minggu buka tidak", "hari libur nasional buka tidak",
        "jam istirahat kantor desa", "break jam berapa", "siang tutup tidak",
        "pelayanan 24 jam", "buka malam tidak", "weekend buka tidak",
        "hari kerja desa cikedokan", "senin sampai jumat jam berapa",
        "pelayanan pagi jam berapa", "pelayanan sore sampai jam berapa",
        "tutup jam berapa", "mulai pelayanan jam berapa", "jam buka pagi",

        "biaya pembuatan surat", "tarif layanan desa", "ongkos bikin surat",
        "bayar surat berapa", "surat gratis atau bayar", "ada biaya tidak",
        "tarif surat pengantar", "biaya surat pindah", "ongkos surat tidak mampu",
        "gratis semua surat", "tidak ada biaya", "tanpa dipungut biaya",
        "cuma-cuma", "free", "no cost", "administrasi berapa",
        "retribusi berapa", "pungutan berapa", "iuran berapa",

        "lama pembuatan surat", "berapa hari selesai", "kapan bisa diambil",
        "proses berapa lama", "estimasi waktu", "durasi pembuatan",
        "surat jadi kapan", "tunggu berapa hari", "menunggu berapa lama",
        "selesai dalam berapa hari", "butuh waktu berapa hari",
        "proses surat pengantar berapa hari", "surat pindah butuh berapa hari",
        "sktm proses berapa hari", "paling cepat berapa hari",
        "paling lama berapa hari", "rata-rata berapa hari jadi",
        "alamat lengkap desa cikedokan", "lokasi kantor desa cikedokan",
        "dimana alamat desa cikedokan", "jalan apa desa cikedokan",
        "alamat jalan raya desa cikedokan", "koordinat desa cikedokan",
        "maps desa cikedokan", "google maps desa cikedokan",
        "arah ke desa cikedokan", "rute ke kantor desa",
        "patokan ke desa cikedokan", "landmark desa cikedokan",
        "dekat apa desa cikedokan", "sebelah mana desa cikedokan",
        "nomor telepon desa", "kontak desa cikedokan", "call center desa",
        "whatsapp desa", "email desa cikedokan", "website desa",
        "sosial media desa", "facebook desa", "instagram desa",
        "cara menghubungi desa", "contact person desa", "cp desa",
        "hotline desa", "customer service desa", "info lebih lanjut",
    ],

    "lanjut": [
        "lanjut", "lanjutkan", "ya lanjut", "siap lanjut", "oke lanjut",
        "sudah siap", "sudah", "siap", "ayo lanjut", "mari lanjut",
        "continue", "proceed", "next", "selanjutnya", "berikutnya",
    ],

    "tanya_nama": [
        "siapa nama saya", "nama saya siapa", "saya siapa", "nama saya apa",
        "siapa saya", "saya bernama", "panggil saya", "nama lengkap saya",
        "apa nama lengkap saya", "siapa nama lengkap saya", "nama saya yang terdaftar",
        "nama saya di sistem", "data nama saya", "identitas nama saya",
        "nama saya gimana", "nama saya bagaimana", "siapa identitas saya",
        "saya terdaftar dengan nama apa", "nama yang tercatat apa",
        "data diri saya nama apa", "profil saya nama siapa",
        "akun saya atas nama siapa", "registrasi saya nama apa",
        "saya masuk sistem dengan nama apa", "nama user saya apa",
        "username saya apa", "id saya apa", "identifikasi saya siapa",
        "saya dikenal dengan nama apa", "saya dipanggil siapa",
        "sebutan untuk saya apa", "nama panggilan saya apa",
        "julukan saya apa", "nama kecil saya apa", "nama lengkap gimana",
    ],

    "perkenalan_nama": [
        "nama saya", "saya", "namaku", "aku", "perkenalkan", "saya bernama",
        "panggil saya", "nama lengkap saya", "saya dipanggil",
        "perkenalkan nama saya", "kenalkan saya", "saya adalah", "aku adalah",
        "nama lengkap saya adalah", "saya bernama lengkap", "nama asli saya",
        "identitas saya", "saya dikenal sebagai", "orang memanggil saya",
        "biasa dipanggil", "akrab dipanggil", "teman-teman panggil saya",
        "keluarga panggil saya", "di rumah dipanggil", "nama kecil saya",
        "nama panggilan saya", "julukan saya", "sebutan saya",
        "gelar saya", "titel saya", "saya bergelar", "lulusan saya",
        "profesi saya", "pekerjaan saya", "jabatan saya", "posisi saya",
        "saya bekerja sebagai", "mata pencaharian saya", "usaha saya",
        "bisnis saya", "keahlian saya", "skill saya", "kemampuan saya",
        "pengalaman saya", "background saya", "latar belakang saya",
    ],

    "tanya_layanan": [
        "layanan apa saja", "surat apa saja", "apa saja yang bisa dibuat",
        "layanan tersedia", "fasilitas apa", "bantuan apa saja",
        "surat apa yang bisa dibuat", "dokumen apa saja",
        "layanan desa apa saja", "pelayanan apa", "jenis surat",
        "macam surat", "kategori surat", "daftar layanan",
        "menu layanan apa saja", "pilihan layanan apa", "opsi layanan apa",
        "service apa saja", "pelayanan yang tersedia", "fasilitas yang ada",
        "bantuan yang bisa diberikan", "dukungan apa saja", "support apa",
        "apa yang bisa dibantu", "bisa bantu apa saja", "bisa bikin apa aja",
        "jenis-jenis surat", "macam-macam surat", "ragam surat",
        "variasi surat", "tipe surat", "kategori dokumen", "klasifikasi surat",
        "dokumen yang bisa dibuat", "berkas yang tersedia", "formulir apa saja",
        "surat keterangan apa saja", "surat pengantar untuk apa",
        "administrasi apa saja", "urusan apa yang bisa dibantu",
        "keperluan apa yang dilayani", "kebutuhan apa yang dipenuhi",
        "prosedur apa saja", "proses apa yang ada", "alur apa saja",
        "syarat apa untuk layanan", "persyaratan layanan apa",
        "cara mendapat layanan", "akses layanan bagaimana",
        "info lengkap layanan", "detail semua layanan", "rincian layanan",
        "spesifikasi layanan", "deskripsi layanan", "penjelasan layanan",
        "panduan layanan", "tutorial layanan", "instruksi layanan",
    ],
    "jawaban_singkat": [
        "agus", "budi", "citra", "dewi", "eko", "fitri", "gunawan", "hani", "indra", "joko",
        "kartika", "lina", "made", "nina", "oki", "putri", "qori", "rina", "sari", "tono",
        "udin", "vina", "wahyu", "xenia", "yani", "zaki", "ahmad", "bambang", "cahya", "dani",
        "eka", "fajar", "gita", "hendra", "ika", "jaka", "krisna", "lestari", "mega", "nanda",
        "olla", "pandu", "qila", "rizki", "sinta", "tommy", "ulfa", "vian", "windi", "yoga",
        "zahra", "andi", "bayu", "candra", "dina", "erni", "fadil", "galih", "haris", "intan",
        "jeremi", "kevin", "laras", "mira", "noval", "okta", "priska", "qonita", "reza",
        "safira", "tika", "ulum", "vera", "wisnu", "yudi", "zara",
        "abdul", "bella", "cindy", "david", "elsa", "fandi", "grace", "hafiz", "ivan", "julia",
        "kania", "lucky", "maya", "nadia", "oscar", "prima", "queen", "randy", "stella", "tedy",
        "ully", "vikry", "wawan", "xavi", "yasmin", "zidan", "arief", "bunga", "chandra", "diana",
        "erik", "fadila", "ghina", "habib", "irma", "jihan", "kiky", "liana", "mahdi", "nayla",
        "omar", "putro", "qiara", "rafi", "salma", "tania", "unggul", "veby", "willy", "yusuf",
        "mas", "mbak", "pak", "bu", "bapak", "ibu", "kakak", "adik", "bang", "neng",
        "kang", "teteh", "aa", "uni", "uda", "kak", "dek", "om", "tante", "paman",
        "bibi", "nenek", "kakek", "ayah", "mama", "papa", "bunda", "abah", "emak",
        "ya", "iya", "oke", "ok", "baik", "siap", "betul", "benar", "tentu", "pasti",
        "boleh", "bisa", "tidak", "ga", "gak", "nggak", "engga", "nope", "no",
        "mungkin", "kayaknya", "sepertinya", "rasa-rasanya", "kali", "deh",
        "emang", "memang", "iyalah", "udah", "sudah", "belum", "lagi", "masih",
        "sekarang", "nanti", "besok", "kemarin", "tadi", "hari ini", "minggu ini",
        "senang", "gembira", "bahagia", "sedih", "kecewa", "marah", "kesal", "bingung",
        "heran", "takut", "khawatir", "lega", "puas", "bangga", "malu", "gugup",
        "sehat", "sakit", "capek", "lelah", "fresh", "fit", "busy", "sibuk",
        "kosong", "luang", "free", "available", "ready", "siap", "done", "selesai",
        "jakarta", "bandung", "surabaya", "medan", "palembang", "makassar", "semarang",
        "depok", "tangerang", "bekasi", "bogor", "yogya", "solo", "malang", "bali",
        "rumah", "kantor", "sekolah", "kampus", "mall", "pasar", "stasiun", "terminal",
    ]
}

class EnsembleClassifier:
    def __init__(self):
        self.vectorizer = TfidfVectorizer(
            max_features=3000,
            min_df=1,
            ngram_range=(1, 3),
            sublinear_tf=True
        )

        self.nb_classifier = MultinomialNB(alpha=0.1)
        self.classifier = self.nb_classifier

        self.is_trained = False
        self.last_predicted_intent = None
        self.last_confidence = 0.0

    def train(self, training_data):

        texts = training_data['text']
        labels = training_data['intent']
        X_train = self.vectorizer.fit_transform(texts)
        self.classifier.fit(X_train, labels)
        self.is_trained = True
        logger.info("Model NLP berhasil dilatih")

    def predict(self, text):
        if not self.is_trained:
            raise Exception("Model belum dilatih!")

        X_test = self.vectorizer.transform([text])
        predicted_intent = self.classifier.predict(X_test)[0]
        probabilities = self.classifier.predict_proba(X_test)[0]
        confidence = max(probabilities)
        self.last_predicted_intent = predicted_intent
        self.last_confidence = confidence

        return predicted_intent, confidence

def preprocess_text(text):
    text = text.lower()
    text = re.sub(r'[^\w\s]', ' ', text)
    text = re.sub(r'\b\d+\b', '', text)
    text = re.sub(r'\s+', ' ', text).strip()
    for word in custom_stopwords:
        text = text.replace(' ' + word + ' ', ' ')
    text = stopword_remover.remove(text)
    text = stemmer.stem(text)

    return text

def get_or_create_user_context(session_id):
    """Mendapatkan atau membuat context pengguna baru"""
    if session_id not in user_contexts:
        user_contexts[session_id] = UserContext()
    return user_contexts[session_id]

def analyze_user_message(message, context):
    """Analisis pesan pengguna untuk ekstraksi nama dan permintaan"""
    extracted_name = context.extract_name_from_message(message)
    if extracted_name:
        context.name = extracted_name
    extracted_request = context.extract_request_from_message(message)
    if extracted_request:
        context.pending_request = extracted_request

    return extracted_name, extracted_request


def extract_request_from_message(message, processed_message):
    """Ekstrak permintaan dari pesan pengguna"""
    requests = {
        'surat_pindah': ['pindah', 'pindahan', 'relokasi', 'pindah rumah', 'pindah alamat'],
        'surat_miskin': ['surat miskin', 'tidak mampu', 'sktm', 'kurang mampu', 'ekonomi lemah'],
        'surat_pengantar': ['surat pengantar', 'pengantar', 'rekomendasi'],
        'cek_status': ['cek status', 'status surat', 'lacak surat']
    }

    message_lower = message.lower()
    for request_type, keywords in requests.items():
        if any(keyword in message_lower for keyword in keywords):
            return request_type
    return None

def generate_contextual_response(message, processed_message, session_id, intent, confidence):
    """Generate respons yang lebih kontekstual berdasarkan percakapan sebelumnya"""
    context = get_or_create_user_context(session_id)
    context.add_message(message, is_bot=False)

    extracted_name = context.extract_name_from_message(message)
    if extracted_name:
        context.name = extracted_name
    extracted_request = extract_request_from_message(message, processed_message)
    if extracted_request:
        context.pending_request = extracted_request
    response_message = ""

    if intent == "salam":
        if context.name:
            response_message = f"Halo {context.name}! Selamat datang di Layanan Chatbot Desa Cikedokan."
        else:
            response_message = "Selamat datang di Layanan Chatbot Desa Cikedokan!"

        if context.pending_request:
            if context.pending_request == "surat_pindah":
                response_message += f"\n\nSaya lihat Anda membutuhkan surat pindah. Saya akan bantu Anda untuk itu."
            elif context.pending_request == "surat_miskin":
                response_message += f"\n\nSaya lihat Anda membutuhkan surat keterangan tidak mampu. Saya akan bantu Anda untuk itu."
            elif context.pending_request == "surat_pengantar":
                response_message += f"\n\nSaya lihat Anda membutuhkan surat pengantar. Saya akan bantu Anda untuk itu."
            response_message += f"\n\nSebelum kita lanjut, apakah Anda ingin:\n1. Langsung mengisi formulir\n2. Mengetahui syarat dan informasi terlebih dahulu\n\nSilakan pilih dengan mengetik angka atau jawaban Anda."
        else:
            response_message += f"\n\nSaya dapat membantu Anda dengan:\n- Pembuatan surat keterangan pindah\n- Pembuatan surat keterangan tidak mampu (SKTM)\n- Pembuatan surat pengantar\n- Pengecekan status surat\n\nAda yang bisa saya bantu?"

    elif context.name and intent != "salam":
        if intent == "surat_pindah":
            response_message = f"Baik {context.name}, saya akan bantu Anda untuk urusan surat pindah."
        elif intent == "surat_miskin":
            response_message = f"Baik {context.name}, saya akan bantu Anda untuk urusan surat keterangan tidak mampu."
        elif intent == "surat_pengantar":
            response_message = f"Baik {context.name}, saya akan bantu Anda untuk urusan surat pengantar."

    context.add_message(response_message, is_bot=True)
    return response_message, context

def handle_clarification_questions(message, processed_message, context):
    """Handle pertanyaan klarifikasi tentang syarat, kriteria, dll"""
    if context.pending_request:
        if any(word in processed_message for word in ['syarat', 'kriteria', 'dokumen', 'berkas', 'persyarat']):
            if context.pending_request == "surat_miskin":
                if context.name:
                    response = f"Baik {context.name}, untuk syarat SKTM adalah:\n\n"
                else:
                    response = "Untuk syarat SKTM adalah:\n\n"

                response += "**Kriteria yang layak:**\n"
                criteria_list = "\n".join([f"• {kriteria}" for kriteria in knowledge_base["surat_keterangan_tidak_mampu"]["kriteria_layak"][:3]])
                response += criteria_list

                response += "\n\n**Dokumen yang diperlukan:**\n"
                doc_list = "\n".join([f"• {dok}" for dok in knowledge_base["surat_keterangan_tidak_mampu"]["syarat_dokumen"][:3]])
                response += doc_list

                response += f"\n\nApakah Anda sudah memenuhi kriteria ini {context.name if context.name else ''}? Jika ya, apakah ingin langsung mengisi formulir?"

                return response

            elif context.pending_request == "surat_pindah":
                if context.name:
                    response = f"Baik {context.name}, untuk syarat surat pindah adalah:\n\n"
                else:
                    response = "Untuk syarat surat pindah adalah:\n\n"

                doc_list = "\n".join([f"• {dok}" for dok in knowledge_base["surat_pindah"]["syarat_dokumen"][:4]])
                response += doc_list

                response += f"\n\nApakah dokumen ini sudah Anda siapkan {context.name if context.name else ''}? Jika ya, apakah ingin langsung mengisi formulir?"

                return response

    return None

def get_faq_response(intent, processed_message, original_message):
    """
    Fungsi untuk memberikan respons FAQ berdasarkan intent dan kata kunci dalam pesan
    """
    if intent == "faq_sktm":
        if any(keyword in processed_message for keyword in ["kriteria", "syarat", "layak", "berhak", "boleh"]):
            criteria_list = "\n".join([f"• {kriteria}" for kriteria in knowledge_base["surat_keterangan_tidak_mampu"]["kriteria_layak"]])
            return f"**Kriteria warga yang layak membuat Surat Keterangan Tidak Mampu (SKTM):**\n\n{criteria_list}\n\nApakah ada yang ingin ditanyakan lebih lanjut?"

        elif any(keyword in processed_message for keyword in ["dokumen", "berkas", "persyarat", "fotocopy"]):
            doc_list = "\n".join([f"• {dok}" for dok in knowledge_base["surat_keterangan_tidak_mampu"]["syarat_dokumen"]])
            return f"**Dokumen yang diperlukan untuk SKTM:**\n\n{doc_list}\n\nApakah ada yang ingin ditanyakan lebih lanjut?"

        elif any(keyword in processed_message for keyword in ["keperluan", "fungsi", "kegunaan", "manfaat", "untuk"]):
            use_list = "\n".join([f"• {guna}" for guna in knowledge_base["surat_keterangan_tidak_mampu"]["keperluan_umum"]])
            return f"**Kegunaan Surat Keterangan Tidak Mampu (SKTM):**\n\n{use_list}\n\nApakah ada yang ingin ditanyakan lebih lanjut?"

        else:
            return "Saya dapat memberikan informasi tentang SKTM mengenai:\n• Kriteria warga yang layak\n• Dokumen yang diperlukan\n• Kegunaan SKTM\n\nSilakan tanyakan lebih spesifik, misalnya: 'Apa kriteria untuk membuat SKTM?'"

    elif intent == "faq_pindah":
        if any(keyword in processed_message for keyword in ["dokumen", "berkas", "syarat", "persyarat", "fotocopy"]):
            doc_list = "\n".join([f"• {dok}" for dok in knowledge_base["surat_pindah"]["syarat_dokumen"]])
            return f"**Dokumen yang diperlukan untuk Surat Pindah:**\n\n{doc_list}\n\nApakah ada yang ingin ditanyakan lebih lanjut?"

        elif any(keyword in processed_message for keyword in ["alasan", "karena", "sebab", "valid", "sah", "boleh"]):
            reason_list = "\n".join([f"• {alasan}" for alasan in knowledge_base["surat_pindah"]["alasan_valid"]])
            return f"**Alasan yang valid untuk pindah domisili:**\n\n{reason_list}\n\nApakah ada yang ingin ditanyakan lebih lanjut?"

        else:
            return "Saya dapat memberikan informasi tentang Surat Pindah mengenai:\n• Dokumen yang diperlukan\n• Alasan yang valid untuk pindah\n\nSilakan tanyakan lebih spesifik, misalnya: 'Dokumen apa saja untuk surat pindah?'"

    elif intent == "faq_pengantar":
        if any(keyword in processed_message for keyword in ["dokumen", "berkas", "syarat", "persyarat", "fotocopy"]):
            doc_list = "\n".join([f"• {dok}" for dok in knowledge_base["surat_pengantar"]["syarat_dokumen"]])
            return f"**Dokumen yang diperlukan untuk Surat Pengantar:**\n\n{doc_list}\n\nApakah ada yang ingin ditanyakan lebih lanjut?"

        elif any(keyword in processed_message for keyword in ["keperluan", "fungsi", "kegunaan", "untuk", "bisa"]):
            use_list = "\n".join([f"• {guna}" for guna in knowledge_base["surat_pengantar"]["jenis_keperluan"]])
            return f"**Kegunaan Surat Pengantar Desa:**\n\n{use_list}\n\nApakah ada yang ingin ditanyakan lebih lanjut?"

        else:
            return "Saya dapat memberikan informasi tentang Surat Pengantar mengenai:\n• Dokumen yang diperlukan\n• Kegunaan surat pengantar\n\nSilakan tanyakan lebih spesifik, misalnya: 'Surat pengantar bisa untuk apa saja?'"

    elif intent == "faq_umum":
        if any(keyword in processed_message for keyword in ["jam", "buka", "tutup", "operasional", "pelayanan"]):
            return f"**Jam Pelayanan Desa Cikedokan:**\n{knowledge_base['informasi_umum']['jam_pelayanan']}\n\nApakah ada yang ingin ditanyakan lebih lanjut?"

        elif any(keyword in processed_message for keyword in ["biaya", "tarif", "ongkos", "bayar", "gratis"]):
            return f"**Informasi Biaya:**\n{knowledge_base['informasi_umum']['biaya_layanan']}\n\nApakah ada yang ingin ditanyakan lebih lanjut?"

        elif any(keyword in processed_message for keyword in ["lama", "proses", "selesai", "hari", "waktu"]):
            time_info = "\n".join([f"• {jenis.replace('_', ' ').title()}: {waktu}" for jenis, waktu in knowledge_base['informasi_umum']['waktu_proses'].items()])
            return f"**Estimasi Waktu Pemrosesan:**\n\n{time_info}\n\nApakah ada yang ingin ditanyakan lebih lanjut?"

        elif any(keyword in processed_message for keyword in ["alamat", "lokasi", "dimana", "kantor"]):
            return f"**Lokasi Pelayanan:**\n{knowledge_base['informasi_umum']['lokasi_pelayanan']}\n\nApakah ada yang ingin ditanyakan lebih lanjut?"

        elif any(keyword in processed_message for keyword in ["telepon", "kontak", "nomor", "email", "hubungi"]):
            return f"**Informasi Kontak:**\n{knowledge_base['informasi_umum']['contact_info']}\n\nApakah ada yang ingin ditanyakan lebih lanjut?"

        else:
            return "Saya dapat memberikan informasi umum tentang:\n• Jam pelayanan\n• Biaya layanan\n• Waktu pemrosesan\n• Lokasi dan kontak\n\nSilakan tanyakan lebih spesifik, misalnya: 'Jam berapa kantor desa buka?'"

    return None
def prepare_training_data():
    training_data = []
    for intent, phrases in intents.items():
        for phrase in phrases:
            processed_text = preprocess_text(phrase)
            training_data.append({'text': processed_text, 'intent': intent})

    return pd.DataFrame(training_data)

def tune_model_parameters():
    """Perform grid search to find optimal hyperparameters."""
    logger.info("Tuning model parameters...")

    all_texts = []
    all_intents = []

    for intent, phrases in intents.items():
        for phrase in phrases:
            processed_text = preprocess_text(phrase)
            all_texts.append(processed_text)
            all_intents.append(intent)
    pipeline = Pipeline([
        ('vectorizer', TfidfVectorizer(ngram_range=(1, 3))),
        ('classifier', MultinomialNB())
    ])


    parameters = {
        'vectorizer__max_features': [2000, 3000, 5000],
        'vectorizer__min_df': [1, 2],
        'classifier__alpha': [0.01, 0.1, 0.5, 1.0]
    }
    grid_search = GridSearchCV(pipeline, parameters, cv=5, scoring='f1_weighted')
    grid_search.fit(all_texts, all_intents)

    logger.info(f"Best parameters: {grid_search.best_params_}")
    logger.info(f"Best cross-validation score: {grid_search.best_score_:.4f}")

    return grid_search.best_params_

def evaluate_model():
    logger.info("Mengevaluasi model NLP dengan metrics...")

    all_texts = []
    all_intents = []

    for intent, phrases in intents.items():
        for phrase in phrases:
            processed_text = preprocess_text(phrase)
            all_texts.append(processed_text)
            all_intents.append(intent)
    texts_train, texts_test, intents_train, intents_test = train_test_split(
        all_texts, all_intents, test_size=0.2, random_state=42, stratify=all_intents
    )

    temp_vectorizer = TfidfVectorizer(max_features=3000, min_df=1, ngram_range=(1, 3), sublinear_tf=True)
    temp_classifier = MultinomialNB(alpha=0.1)
    X_train = temp_vectorizer.fit_transform(texts_train)
    temp_classifier.fit(X_train, intents_train)
    X_test = temp_vectorizer.transform(texts_test)
    predictions = temp_classifier.predict(X_test)
    accuracy = accuracy_score(intents_test, predictions)
    report = classification_report(intents_test, predictions, zero_division=0)
    conf_matrix = confusion_matrix(intents_test, predictions)
    logger.info(f"Akurasi Model: {accuracy:.4f}")
    logger.info(f"Classification Report:\n{report}")
    logger.info(f"Confusion Matrix:\n{conf_matrix}")
    class_metrics = {}
    report_dict = classification_report(intents_test, predictions, output_dict=True, zero_division=0)

    for intent in set(intents_test):
        if intent in report_dict:
            class_metrics[intent] = {
                'precision': report_dict[intent]['precision'],
                'recall': report_dict[intent]['recall'],
                'f1-score': report_dict[intent]['f1-score'],
                'support': report_dict[intent]['support']
            }


    return {
        'accuracy': accuracy,
        'class_metrics': class_metrics,
        'confusion_matrix': conf_matrix.tolist(),
        'classification_report': report
    }

nb_classifier = EnsembleClassifier()
training_data = prepare_training_data()
nb_classifier.train(training_data)
active_conversations = {}

user_contexts = {}

class UserContext:
    def __init__(self):
        self.name = None
        self.current_conversation_stage = "initial"
        self.pending_request = None
        self.conversation_history = []
        self.extracted_info = {}
        self.waiting_for_choice = False
        self.waiting_for_name = False
        self.just_introduced = False

    def add_message(self, message, is_bot=False):
        self.conversation_history.append({
            'message': message,
            'is_bot': is_bot,
            'timestamp': datetime.now().isoformat()
        })

    def extract_name_from_message(self, message):
        patterns = [
            r'halo saya (\w+)',
            r'hai saya (\w+)',
            r'nama saya (\w+)',
            r'saya (\w+)',
            r'perkenalkan saya (\w+)',
        ]

        message_lower = message.lower()
        for pattern in patterns:
            match = re.search(pattern, message_lower)
            if match:
                name = match.group(1).title()
                common_words = ['mau', 'ingin', 'butuh', 'perlu', 'akan', 'sudah', 'bisa', 'boleh']
                if name.lower() not in common_words:
                    return name
        return None

    def extract_request_from_message(self, message):
        """Ekstrak permintaan dari pesan pengguna"""
        message_lower = message.lower()

        if any(word in message_lower for word in ['pindah', 'pindahan', 'relokasi']):
            return 'surat_pindah'
        if any(word in message_lower for word in ['tidak mampu', 'miskin', 'sktm', 'kurang mampu']):
            return 'surat_miskin'
        if any(word in message_lower for word in ['pengantar', 'rekomendasi']):
            return 'surat_pengantar'
        if any(word in message_lower for word in ['status', 'lacak', 'cek']):
            return 'cek_status'
        if 'surat' in message_lower and not any(word in message_lower for word in ['pindah', 'tidak mampu', 'miskin', 'pengantar']):
            return 'surat_umum'

        return None

    def is_likely_name(self, text):
        """Cek apakah teks kemungkinan adalah nama"""
        common_words = ['mau', 'ingin', 'butuh', 'perlu', 'akan', 'sudah', 'bisa', 'boleh',
                       'tidak', 'ya', 'iya', 'saya', 'aku', 'kamu', 'anda', 'dengan',
                       'untuk', 'dari', 'ke', 'di', 'pada', 'dalam', 'lagi', 'juga']

        words = text.lower().split()
        if len(words) <= 3 and not any(word in common_words for word in words):

            if all(word.isalpha() for word in words):
                return True
        return False

    def extract_simple_name(self, message):
        """Ekstrak nama sederhana dari pesan pendek"""
        if len(message.split()) <= 3 and self.is_likely_name(message):
            return message.strip().title()
        return None

    def is_first_interaction(self):
        """Cek apakah ini interaksi pertama user"""
        return len(self.conversation_history) == 0 or (
            len(self.conversation_history) <= 2 and not self.name
        )

    def should_ask_name(self):
        """Cek apakah bot harus meminta nama"""
        return not self.name and not self.waiting_for_name

@app.route('/api/test', methods=['GET'])
def test_connection():
    logger.info("Endpoint test dipanggil")
    return jsonify({'status': 'success', 'message': 'API NLP berjalan dengan baik!'})

@app.route('/api/chat', methods=['POST'])
def chat():
    try:
        data = request.json
        user_message = data.get('message', '')
        session_id = data.get('session_id', 'default_session')
        form_data = data.get('form_data', {})
        queue_number = data.get('queue_number', None)

        logger.info(f"Menerima pesan dari session {session_id}: {user_message}")

        if session_id not in active_conversations:
            active_conversations[session_id] = []

        active_conversations[session_id].append({
            'user': user_message,
            'timestamp': datetime.now().isoformat()
        })
        processed_message = preprocess_text(user_message)
        response = generate_response(processed_message, user_message, session_id, form_data, queue_number)
        active_conversations[session_id].append({
            'bot': response.get('message', ''),
            'timestamp': datetime.now().isoformat()
        })

        return jsonify(response)
    except Exception as e:
        logger.error(f"Error dalam endpoint chat: {str(e)}")
        return jsonify({
            'status': 'error',
            'message': 'Terjadi kesalahan pada server. Silakan coba lagi nanti.'
        }), 500

@app.route('/api/check_status', methods=['POST'])
def check_status():
    try:
        data = request.json
        queue_number = data.get('queue_number', '')
        logger.info(f"Cek status untuk nomor antrian {queue_number}")
        if not (queue_number and (queue_number.startswith('DESA-') or re.match(r'^\d+$', queue_number))):
            return jsonify({
                'status': 'error',
                'message': f'Format nomor antrian tidak valid. Gunakan format DESA-XXXXXXXX'
            }), 400
        statuses = {
            "1": "sedang diproses",
            "2": "menunggu verifikasi",
            "3": "selesai dan dapat diambil",
            "DESA-202505050001": "sedang diproses",
            "DESA-202505050002": "menunggu verifikasi",
            "DESA-202505050003": "selesai dan dapat diambil"
        }

        admin_notes = {
            "DESA-202505050001": "Menunggu verifikasi data dari RT",
            "DESA-202505050002": "Dokumen sedang ditandatangani Kepala Desa",
            "DESA-202505050003": "Surat sudah siap diambil, harap bawa KTP asli",
        }

        status = statuses.get(str(queue_number), "tidak ditemukan")
        notes = admin_notes.get(str(queue_number), "")
        if status == "tidak ditemukan":
            return jsonify({
                'status': 'error',
                'message': f'Surat dengan nomor antrian {queue_number} tidak ditemukan.'
            })

        message = f'Status surat dengan nomor {queue_number} adalah {status}'
        if notes:
            message += f'\n\nCatatan admin: {notes}'

        return jsonify({
            'status': 'success',
            'message': message,
            'letter_status': status,
            'admin_notes': notes
        })
    except Exception as e:
        logger.error(f"Error dalam endpoint check_status: {str(e)}")
        return jsonify({
            'status': 'error',
            'message': 'Terjadi kesalahan saat mengecek status surat.'
        }), 500

@app.route('/api/submit_form', methods=['POST'])
def submit_form():
    try:
        data = request.json
        form_type = data.get('form_type', '')
        form_data = data.get('form_data', {})

        logger.info(f"Menerima pengajuan formulir {form_type}")
        queue_number = generate_queue_number()
        save_form_data(form_type, form_data, queue_number)

        return jsonify({
            'status': 'success',
            'message': f'Formulir berhasil dikirim! Nomor antrian Anda adalah "{queue_number}"',
            'queue_number': queue_number
        })
    except Exception as e:
        logger.error(f"Error dalam endpoint submit_form: {str(e)}")
        return jsonify({
            'status': 'error',
            'message': 'Terjadi kesalahan saat mengirim formulir.'
        }), 500


@app.route('/api/model_evaluation', methods=['GET'])
def get_model_evaluation():
    try:
        evaluation_results = evaluate_model()
        return jsonify(evaluation_results)
    except Exception as e:
        logger.error(f"Error dalam endpoint model_evaluation: {str(e)}")
        return jsonify({
            'status': 'error',
            'message': 'Terjadi kesalahan saat melakukan evaluasi model.'
        }), 500


@app.route('/api/tune_model', methods=['GET'])
def api_tune_model():
    """Endpoint to tune model parameters."""
    try:
        best_params = tune_model_parameters()
        return jsonify({
            'status': 'success',
            'best_parameters': best_params
        })
    except Exception as e:
        logger.error(f"Error in tuning model: {str(e)}")
        return jsonify({
            'status': 'error',
            'message': 'Terjadi kesalahan saat tuning model.'
        }), 500

@app.route('/api/debug_intent', methods=['POST'])
def debug_intent():
    try:
        data = request.json
        message = data.get('message', '')

        processed = preprocess_text(message)
        intent, confidence = nb_classifier.predict(processed)

        return jsonify({
            'original_message': message,
            'processed_message': processed,
            'predicted_intent': intent,
            'confidence': confidence,
            'is_faq_intent': intent in ["faq_sktm", "faq_pindah", "faq_pengantar", "faq_umum"]
        })
    except Exception as e:
        return jsonify({'error': str(e)})
def generate_response(processed_message, original_message, session_id, form_data, queue_number):
    """Generate respons dengan alur natural yang meminta nama di awal"""

    context = get_or_create_user_context(session_id)
    context.add_message(original_message, is_bot=False)

    if processed_message == "batal" or original_message.lower() == "batal":
        context.waiting_for_choice = False
        context.waiting_for_name = False
        context.pending_request = None
        context.current_conversation_stage = "initial"
        response = "Pengisian formulir telah dibatalkan. Ada yang bisa saya bantu lainnya?"
        context.add_message(response, is_bot=True)
        return {
            'status': 'success',
            'message': response,
            'intent': 'batal',
            'confidence': 1.0,
            'form_cancelled': True
        }

    tidak_ada_patterns = ['tidak ada', 'tidak', 'tidak perlu', 'cukup', 'sudah cukup', 'sudah',
                         'ga ada', 'gak ada', 'udah', 'nggak ada', 'ngga ada', 'itu saja',
                         'itu aja', 'cukup sekian', 'selesai']
    if original_message.lower() in tidak_ada_patterns:
        context.waiting_for_choice = False
        context.waiting_for_name = False
        context.pending_request = None
        context.current_conversation_stage = "initial"
        context.name = None

        response = 'Baik. Jika membutuhkan bantuan lagi, silakan mulai dengan menyebutkan nama Anda.'
        context.add_message(response, is_bot=True)
        return {
            'status': 'success',
            'message': response,
            'intent': 'tidak_ada',
            'confidence': 1.0,
            'reset_chat': True
        }
    if not context.name and not context.waiting_for_name:
        extracted_name = context.extract_name_from_message(original_message)
        if extracted_name:
            context.name = extracted_name
            context.current_conversation_stage = "name_received"
            context.waiting_for_name = False
            response = f"Selamat datang {context.name} di Layanan Chatbot Desa Cikedokan!\n\nSaya dapat membantu Anda dengan:\n1. Pembuatan surat keterangan pindah\n2. Pembuatan surat keterangan tidak mampu (SKTM)\n3. Pembuatan surat pengantar\n4. Pengecekan status surat\n\nLayanan apa yang Anda butuhkan?"

            context.add_message(response, is_bot=True)
            return {
                'status': 'success',
                'message': response,
                'intent': 'welcome_with_name',
                'confidence': 1.0
            }
        else:
            context.waiting_for_name = True
            context.current_conversation_stage = "waiting_name"
            response = "Halo! Selamat datang di Layanan Chatbot Desa Cikedokan. Boleh saya tahu nama Anda terlebih dahulu?"

            context.add_message(response, is_bot=True)
            return {
                'status': 'success',
                'message': response,
                'intent': 'request_name',
                'confidence': 1.0
            }

    if context.waiting_for_name and not context.name:
        extracted_name = context.extract_name_from_message(original_message)
        if not extracted_name:
            extracted_name = context.extract_simple_name(original_message)
        if extracted_name:
            context.name = extracted_name
            context.waiting_for_name = False
            context.current_conversation_stage = "name_received"
            response = f"Selamat datang {context.name} di Layanan Chatbot Desa Cikedokan!\n\nSaya dapat membantu Anda dengan:\n1. Pembuatan surat keterangan pindah\n2. Pembuatan surat keterangan tidak mampu (SKTM)\n3. Pembuatan surat pengantar\n4. Pengecekan status surat\n\nLayanan apa yang Anda butuhkan?"
            context.add_message(response, is_bot=True)
            return {
                'status': 'success',
                'message': response,
                'intent': 'name_received',
                'confidence': 1.0
            }
        else:
            response = "Maaf, saya tidak menangkap nama Anda dengan jelas. Boleh diulangi nama Anda?"
            context.add_message(response, is_bot=True)
            return {
                'status': 'success',
                'message': response,
                'intent': 'clarify_name',
                'confidence': 1.0
            }
    if context.waiting_for_choice and original_message.strip() in ['1', '2']:
        context.waiting_for_choice = False

        if original_message.strip() == '1':
            return generate_form_response(context.pending_request, context)
        elif original_message.strip() == '2':
            return generate_requirement_info(context.pending_request, context)
    if original_message.lower() in ['lanjut', 'lanjutkan', 'ya lanjut', 'siap lanjut', 'oke lanjut', 'sudah siap', 'siap']:
        if context.pending_request:
            return generate_form_response(context.pending_request, context)
    def detect_queue_number(message):
        patterns = [
            r'cek status.*?nomor\s+(DESA-\d+)',
            r'status\s+(DESA-\d+)',
            r'surat\s+(DESA-\d+)',
            r'(nomor\s+)?antrian\s+(DESA-\d+)',
            r'\b(DESA-\d+)\b'
        ]

        for pattern in patterns:
            match = re.search(pattern, message, re.IGNORECASE)
            if match:
                if 'antrian' in pattern:
                    return match.group(2)
                return match.group(1)
        return None

    queue_number_match = detect_queue_number(original_message)
    if queue_number_match and re.match(r'^DESA-\d+$', queue_number_match, re.IGNORECASE):
        return check_letter_status(queue_number_match)
    try:
        intent, confidence = nb_classifier.predict(processed_message)
        CONFIDENCE_THRESHOLD = 0.3
        if confidence < CONFIDENCE_THRESHOLD:
            intent = "unknown"
            confidence = 0.0
    except Exception as e:
        logger.error(f"Error saat prediksi intent: {str(e)}")
        intent, confidence = "unknown", 0.0
    if intent in ["faq_sktm", "faq_pindah", "faq_pengantar", "faq_umum"]:
        faq_response = get_faq_response(intent, processed_message, original_message)
        if faq_response:
            faq_response = faq_response.replace("Apakah ada yang ingin ditanyakan lebih lanjut?",
                                              f"Apakah ada yang ingin ditanyakan lebih lanjut, {context.name}?")
            context.add_message(faq_response, is_bot=True)
            return {
                'status': 'success',
                'message': faq_response,
                'intent': intent,
                'confidence': float(confidence)
            }
    elif intent == "salam":
        response = f"Halo lagi {context.name}! Ada yang bisa saya bantu?\n\nSaya dapat membantu dengan:\n1. Pembuatan surat keterangan pindah\n2. Pembuatan surat keterangan tidak mampu (SKTM)\n3. Pembuatan surat pengantar\n4. Pengecekan status surat"
        context.add_message(response, is_bot=True)
        return {
            'status': 'success',
            'message': response,
            'intent': intent,
            'confidence': float(confidence)
        }
    elif intent == "tanya_layanan" or any(keyword in processed_message for keyword in ['layanan', 'bantuan', 'fasilitas']):
        response = f"Baik {context.name}, saya dapat membantu Anda dengan layanan berikut:\n\n"
        response += "📋 **Layanan Pembuatan Surat:**\n"
        response += "• Surat keterangan pindah domisili\n"
        response += "• Surat keterangan tidak mampu (SKTM)\n"
        response += "• Surat pengantar untuk berbagai keperluan\n\n"
        response += "📊 **Layanan Informasi:**\n"
        response += "• Pengecekan status surat yang sudah diajukan\n"
        response += "• Informasi syarat dan dokumen\n"
        response += "• Panduan prosedur pengajuan\n\n"
        response += f"Layanan mana yang Anda butuhkan, {context.name}?"

        context.add_message(response, is_bot=True)
        return {
            'status': 'success',
            'message': response,
            'intent': 'layanan_info',
            'confidence': 1.0
        }
    elif intent in ["surat_pindah", "surat_miskin", "surat_pengantar"]:
        service_names = {
            "surat_pindah": "surat keterangan pindah",
            "surat_miskin": "surat keterangan tidak mampu",
            "surat_pengantar": "surat pengantar"
        }

        response = f"Baik {context.name}, saya akan bantu Anda untuk urusan {service_names[intent]}."
        context.pending_request = intent

        response += "\n\nApakah Anda ingin:\n1. Langsung mengisi formulir\n2. Mengetahui syarat dan informasi terlebih dahulu\n\nSilakan ketik 1 atau 2."
        context.waiting_for_choice = True
        context.add_message(response, is_bot=True)
        return {
            'status': 'success',
            'message': response,
            'intent': intent,
            'confidence': float(confidence)
        }
    elif intent == "terima_kasih":
        response = f'Sama-sama {context.name}! Senang bisa membantu Anda. Ada lagi yang bisa saya bantu?'
        context.add_message(response, is_bot=True)
        return {
            'status': 'success',
            'message': response,
            'intent': intent,
            'confidence': float(confidence)
        }
    elif intent == "cek_status":
        response = f'Baik {context.name}, untuk mengecek status surat, silakan ketik salah satu format berikut:\n- "Cek status nomor DESA-202505050001"\n- "Surat DESA-202505050001"\n- "Status DESA-202505050001"\n- atau langsung dengan nomor "DESA-202505050001"'
        context.add_message(response, is_bot=True)
        return {
            'status': 'success',
            'message': response,
            'intent': intent,
            'confidence': float(confidence)
        }
    else:
        response = f'Maaf {context.name}, saya tidak memahami permintaan Anda. Silakan sebutkan kebutuhan Anda dengan lebih jelas.\n\nContoh:\n- "Saya butuh surat pindah"\n- "Mau buat SKTM untuk beasiswa"\n- "Layanan apa saja?"\n- "Cek status surat DESA-202505050001"'

        context.add_message(response, is_bot=True)
        return {
            'status': 'success',
            'message': response,
            'intent': 'unknown',
            'confidence': 0.0
        }
def generate_welcome_with_name(name):
    """Generate welcome message setelah mendapat nama"""
    return f"Selamat datang {name} di Layanan Chatbot Desa Cikedokan!\n\nSaya dapat membantu Anda dengan:\n1. Pembuatan surat keterangan pindah\n2. Pembuatan surat keterangan tidak mampu (SKTM)\n3. Pembuatan surat pengantar\n4. Pengecekan status surat\n\nLayanan apa yang Anda butuhkan?"

def generate_response_normal(processed_message, original_message, session_id, form_data, queue_number):
    """Generate respons normal setelah nama sudah diketahui"""

    context = get_or_create_user_context(session_id)
    if context.waiting_for_choice and original_message.strip() in ['1', '2']:
        context.waiting_for_choice = False

        if original_message.strip() == '1':
            return generate_form_response(context.pending_request, context)
        elif original_message.strip() == '2':
            return generate_requirement_info(context.pending_request, context)
    if original_message.lower() in ['lanjut', 'lanjutkan', 'ya lanjut', 'siap lanjut', 'oke lanjut', 'sudah siap', 'siap']:
        if context.pending_request:
            return generate_form_response(context.pending_request, context)

    def detect_queue_number(message):
        patterns = [
            r'cek status.*?nomor\s+(DESA-\d+)',
            r'status\s+(DESA-\d+)',
            r'surat\s+(DESA-\d+)',
            r'(nomor\s+)?antrian\s+(DESA-\d+)',
            r'\b(DESA-\d+)\b'
        ]

        for pattern in patterns:
            match = re.search(pattern, message, re.IGNORECASE)
            if match:
                if 'antrian' in pattern:
                    return match.group(2)
                return match.group(1)
        return None

    queue_number_match = detect_queue_number(original_message)
    if queue_number_match and re.match(r'^DESA-\d+$', queue_number_match, re.IGNORECASE):
        return check_letter_status(queue_number_match)

    try:
        intent, confidence = nb_classifier.predict(processed_message)
        CONFIDENCE_THRESHOLD = 0.3

        if confidence < CONFIDENCE_THRESHOLD:
            intent = "unknown"
            confidence = 0.0
    except Exception as e:
        logger.error(f"Error saat prediksi intent: {str(e)}")
        intent, confidence = "unknown", 0.0

    if intent in ["faq_sktm", "faq_pindah", "faq_pengantar", "faq_umum"]:
        faq_response = get_faq_response(intent, processed_message, original_message)
        if faq_response:
            faq_response = faq_response.replace("Apakah ada yang ingin ditanyakan lebih lanjut?",
                                              f"Apakah ada yang ingin ditanyakan lebih lanjut, {context.name}?")
            context.add_message(faq_response, is_bot=True)
            return {
                'status': 'success',
                'message': faq_response,
                'intent': intent,
                'confidence': float(confidence)
            }

    elif intent == "salam":
        response = f"Halo lagi {context.name}! Ada yang bisa saya bantu?\n\nSaya dapat membantu dengan:\n1. Pembuatan surat keterangan pindah\n2. Pembuatan surat keterangan tidak mampu (SKTM)\n3. Pembuatan surat pengantar\n4. Pengecekan status surat"
        context.add_message(response, is_bot=True)
        return {
            'status': 'success',
            'message': response,
            'intent': intent,
            'confidence': float(confidence)
        }

    elif intent == "tanya_layanan" or any(keyword in processed_message for keyword in ['layanan', 'bantuan', 'fasilitas']):
        response = f"Baik {context.name}, saya dapat membantu Anda dengan layanan berikut:\n\n"
        response += "📋 **Layanan Pembuatan Surat:**\n"
        response += "• Surat keterangan pindah domisili\n"
        response += "• Surat keterangan tidak mampu (SKTM)\n"
        response += "• Surat pengantar untuk berbagai keperluan\n\n"
        response += "📊 **Layanan Informasi:**\n"
        response += "• Pengecekan status surat yang sudah diajukan\n"
        response += "• Informasi syarat dan dokumen\n"
        response += "• Panduan prosedur pengajuan\n\n"
        response += f"Layanan mana yang Anda butuhkan, {context.name}?"

        context.add_message(response, is_bot=True)
        return {
            'status': 'success',
            'message': response,
            'intent': 'layanan_info',
            'confidence': 1.0
        }

    elif intent in ["surat_pindah", "surat_miskin", "surat_pengantar"]:
        service_names = {
            "surat_pindah": "surat keterangan pindah",
            "surat_miskin": "surat keterangan tidak mampu",
            "surat_pengantar": "surat pengantar"
        }

        response = f"Baik {context.name}, saya akan bantu Anda untuk urusan {service_names[intent]}."
        context.pending_request = intent

        response += "\n\nApakah Anda ingin:\n1. Langsung mengisi formulir\n2. Mengetahui syarat dan informasi terlebih dahulu\n\nSilakan ketik 1 atau 2."
        context.waiting_for_choice = True
        context.add_message(response, is_bot=True)
        return {
            'status': 'success',
            'message': response,
            'intent': intent,
            'confidence': float(confidence)
        }

    elif intent == "terima_kasih":
        response = f'Sama-sama {context.name}! Senang bisa membantu Anda. Ada lagi yang bisa saya bantu?'
        context.add_message(response, is_bot=True)
        return {
            'status': 'success',
            'message': response,
            'intent': intent,
            'confidence': float(confidence)
        }

    elif intent == "cek_status":
        response = f'Baik {context.name}, untuk mengecek status surat, silakan ketik salah satu format berikut:\n- "Cek status nomor DESA-202505050001"\n- "Surat DESA-202505050001"\n- "Status DESA-202505050001"\n- atau langsung dengan nomor "DESA-202505050001"'
        context.add_message(response, is_bot=True)
        return {
            'status': 'success',
            'message': response,
            'intent': intent,
            'confidence': float(confidence)
        }

    else:
        response = f'Maaf {context.name}, saya tidak memahami permintaan Anda. Silakan sebutkan kebutuhan Anda dengan lebih jelas.\n\nContoh:\n- "Saya butuh surat pindah"\n- "Mau buat SKTM untuk beasiswa"\n- "Layanan apa saja?"\n- "Cek status surat DESA-202505050001"'

        context.add_message(response, is_bot=True)
        return {
            'status': 'success',
            'message': response,
            'intent': 'unknown',
            'confidence': 0.0
        }

def generate_form_response(form_type, context):
    """Generate respons formulir dengan konteks personal"""
    name_part = f" {context.name}" if context.name else ""

    form_configs = {
        'surat_pindah': {
            'message': f'Baik{name_part}, untuk membuat surat keterangan pindah, silakan isi form berikut:\n\n(Catatan: Ketik "batal" jika Anda ingin membatalkan pengisian formulir)',
            'form_fields': [
                {'name': 'nik', 'label': 'NIK', 'type': 'text', 'required': True},
                {'name': 'nama', 'label': 'Nama Lengkap', 'type': 'text', 'required': True},
                {'name': 'telepon', 'label': 'Telepon Pemohon', 'type': 'text', 'required': True},
                {'name': 'alasan_pindah', 'label': 'Alasan Pindah', 'type': 'select', 'required': True,
                 'options': ['PEKERJAAN', 'PENDIDIKAN', 'KEAMANAN', 'KESEHATAN', 'PERUMAHAN', 'KELUARGA', 'LAINNYA']},
                {'name': 'alamat_tujuan', 'label': 'Alamat Tujuan', 'type': 'textarea', 'required': True}
            ]
        },
        'surat_miskin': {
            'message': f'Baik{name_part}, untuk membuat surat keterangan tidak mampu, silakan isi form berikut:\n\n(Catatan: Ketik "batal" jika Anda ingin membatalkan pengisian formulir)',
            'form_fields': [
                {'name': 'nik', 'label': 'NIK', 'type': 'text', 'required': True},
                {'name': 'nama', 'label': 'Nama Lengkap', 'type': 'text', 'required': True},
                {'name': 'keperluan', 'label': 'Keperluan', 'type': 'textarea', 'required': True}
            ]
        },
        'surat_pengantar': {
            'message': f'Baik{name_part}, untuk membuat surat keterangan pengantar, silakan isi form berikut:\n\n(Catatan: Ketik "batal" jika Anda ingin membatalkan pengisian formulir)',
            'form_fields': [
                {'name': 'nik', 'label': 'NIK', 'type': 'text', 'required': True},
                {'name': 'nama', 'label': 'Nama Lengkap', 'type': 'text', 'required': True},
                {'name': 'keperluan', 'label': 'Keperluan', 'type': 'textarea', 'required': True}
            ]
        }
    }

    config = form_configs.get(form_type)
    if config:
        response = {
            'status': 'success',
            'message': config['message'],
            'intent': form_type,
            'confidence': 1.0,
            'show_form': True,
            'form_type': form_type,
            'form_fields': config['form_fields']
        }
        return response

def generate_requirement_info(request_type, context):
    """Generate informasi syarat dengan konteks personal"""
    name_part = f" {context.name}" if context.name else ""

    if request_type == "surat_miskin":
        response = f"Baik{name_part}, berikut informasi lengkap tentang Surat Keterangan Tidak Mampu (SKTM):\n\n"
        response += "**Kriteria yang layak:**\n"
        criteria_list = "\n".join([f"• {kriteria}" for kriteria in knowledge_base["surat_keterangan_tidak_mampu"]["kriteria_layak"][:5]])
        response += criteria_list
        response += "\n\n**Dokumen yang diperlukan:**\n"
        doc_list = "\n".join([f"• {dok}" for dok in knowledge_base["surat_keterangan_tidak_mampu"]["syarat_dokumen"][:5]])
        response += doc_list
        response += f"\n\nApakah sudah memenuhi kriteria ini{name_part}? Ketik 'lanjut' untuk mengisi formulir."
    elif request_type == "surat_pindah":
        response = f"Baik{name_part}, berikut informasi tentang Surat Pindah:\n\n"
        response += "**Dokumen yang diperlukan:**\n"
        doc_list = "\n".join([f"• {dok}" for dok in knowledge_base["surat_pindah"]["syarat_dokumen"][:5]])
        response += doc_list
        response += f"\n\nApakah dokumen sudah siap{name_part}? Ketik 'lanjut' untuk mengisi formulir."
    else:
        response = "Informasi syarat tidak tersedia untuk jenis surat ini."

    return {
        'status': 'success',
        'message': response,
        'intent': 'requirement_info',
        'confidence': 1.0
    }

def generate_response_with_context(processed_message, original_message, session_id, form_data, queue_number):
    """Versi generate_response yang sudah diperbaiki dengan context management"""

    context = get_or_create_user_context(session_id)

    if processed_message == "batal" or original_message.lower() == "batal":
        logger.info(f"Pembatalan formulir terdeteksi dari session {session_id}")
        return {
            'status': 'success',
            'message': 'Pengisian formulir telah dibatalkan. Ada yang bisa saya bantu lainnya?',
            'intent': 'batal',
            'confidence': 1.0,
            'form_cancelled': True
        }
    if original_message.strip() in ['1', '2'] and context.pending_request:
        if original_message.strip() == '1':
            if context.pending_request == "surat_pindah":
                return generate_form_response("surat_pindah", context)
            elif context.pending_request == "surat_miskin":
                return generate_form_response("surat_miskin", context)
            elif context.pending_request == "surat_pengantar":
                return generate_form_response("surat_pengantar", context)
        elif original_message.strip() == '2':
            return generate_requirement_info(context.pending_request, context)

    def detect_queue_number(message):
        patterns = [
            r'cek status.*?nomor\s+(DESA-\d+)',
            r'status\s+(DESA-\d+)',
            r'surat\s+(DESA-\d+)',
            r'(nomor\s+)?antrian\s+(DESA-\d+)',
            r'\b(DESA-\d+)\b'
        ]

        for pattern in patterns:
            match = re.search(pattern, message, re.IGNORECASE)
            if match:
                if 'antrian' in pattern:
                    return match.group(2)
                return match.group(1)
        return None

    queue_number_match = detect_queue_number(original_message)
    if queue_number_match and re.match(r'^DESA-\d+$', queue_number_match, re.IGNORECASE):
        return check_letter_status(queue_number_match)

    try:
        intent, confidence = nb_classifier.predict(processed_message)
        CONFIDENCE_THRESHOLD = 0.3

        if confidence < CONFIDENCE_THRESHOLD:
            intent = "unknown"
            confidence = 0.0
    except Exception as e:
        logger.error(f"Error saat prediksi intent: {str(e)}")
        intent, confidence = "unknown", 0.0

    if intent in ["faq_sktm", "faq_pindah", "faq_pengantar", "faq_umum"]:
        faq_response = get_faq_response(intent, processed_message, original_message)
        if faq_response:
            if context.name:
                faq_response = faq_response.replace("Apakah ada yang ingin ditanyakan lebih lanjut?",
                                                  f"Apakah ada yang ingin ditanyakan lebih lanjut, {context.name}?")
            return {
                'status': 'success',
                'message': faq_response,
                'intent': intent,
                'confidence': float(confidence)
            }

    clarification_response = handle_clarification_questions(original_message, processed_message, context)
    if clarification_response:
        return {
            'status': 'success',
            'message': clarification_response,
            'intent': 'clarification',
            'confidence': float(confidence)
        }

    if intent in ["salam", "surat_pindah", "surat_miskin", "surat_pengantar"]:
        contextual_response, updated_context = generate_contextual_response(
            original_message, processed_message, session_id, intent, confidence
        )

        if intent == "salam":
            return {
                'status': 'success',
                'message': contextual_response,
                'intent': intent,
                'confidence': float(confidence)
            }
        elif intent in ["surat_pindah", "surat_miskin", "surat_pengantar"] and updated_context.pending_request:
            return {
                'status': 'success',
                'message': contextual_response + "\n\nApakah Anda ingin:\n1. Langsung mengisi formulir\n2. Mengetahui syarat dan informasi terlebih dahulu\n\nSilakan ketik 1 atau 2.",
                'intent': intent,
                'confidence': float(confidence)
            }
    if intent == "terima_kasih":
        if context.name:
            return {
                'status': 'success',
                'message': f'Sama-sama {context.name}! Senang bisa membantu Anda. Ada lagi yang bisa saya bantu?',
                'intent': intent,
                'confidence': float(confidence)
            }
        else:
            return {
                'status': 'success',
                'message': 'Sama-sama! Senang bisa membantu Anda. Ada lagi yang bisa saya bantu?',
                'intent': intent,
                'confidence': float(confidence)
            }
    elif intent == "cek_status":
        return {
            'status': 'success',
            'message': 'Untuk mengecek status surat, silakan ketik:\n- "Cek status nomor DESA-202505050001"\n- "Surat DESA-202505050001"\n- "Status DESA-202505050001"\n- atau cukup dengan "DESA-202505050001" saja',
            'intent': intent,
            'confidence': float(confidence)
        }
    else:
        return {
            'status': 'success',
            'message': 'Maaf, saya tidak memahami pesan Anda. Silakan ketik salah satu kebutuhan berikut dengan bahasa Anda sendiri:\n- Surat keterangan pindah\n- Surat keterangan tidak mampu (SKTM)\n- Surat pengantar\n- Cek status surat\n\nContoh: "Saya butuh surat pindah" atau "Cek status surat DESA-202505050001"',
            'intent': 'unknown',
            'confidence': 0.0
        }
def generate_form_response(form_type, context):
    """Generate respons formulir dengan konteks personal"""
    name_part = f" {context.name}" if context.name else ""
    form_configs = {
        'surat_pindah': {
            'message': f'Baik{name_part}, untuk membuat surat keterangan pindah, silakan isi form berikut:\n\n(Catatan: Ketik "batal" jika Anda ingin membatalkan pengisian formulir)',
            'form_fields': [
                {'name': 'nik', 'label': 'NIK', 'type': 'text', 'required': True},
                {'name': 'nama', 'label': 'Nama Lengkap', 'type': 'text', 'required': True},
                {'name': 'telepon', 'label': 'Telepon Pemohon', 'type': 'text', 'required': True},
                {'name': 'alasan_pindah', 'label': 'Alasan Pindah', 'type': 'select', 'required': True,
                 'options': ['PEKERJAAN', 'PENDIDIKAN', 'KEAMANAN', 'KESEHATAN', 'PERUMAHAN', 'KELUARGA', 'LAINNYA']},
                {'name': 'klasifikasi_pindah', 'label': 'Klasifikasi Pindah', 'type': 'select', 'required': True,
                 'options': ['DALAM SATU DESA/KELURAHAN', 'ANTAR DESA/KELURAHAN', 'ANTAR KECAMATAN', 'ANTAR KAB/KOTA', 'ANTAR PROVINSI']},
                {'name': 'alamat_tujuan', 'label': 'Alamat Tujuan', 'type': 'textarea', 'required': True},
                {'name': 'rt_rw_dusun', 'label': 'RT, RW, Dusun', 'type': 'text', 'required': True},
                {'name': 'desa_kelurahan', 'label': 'Desa/Kelurahan', 'type': 'text', 'required': True},
                {'name': 'kode_pos_telepon', 'label': 'Kode Pos / Telepon', 'type': 'text', 'required': True},
                {'name': 'jenis_kepindahan', 'label': 'Jenis Kepindahan', 'type': 'select', 'required': True,
                 'options': ['KEP. KELUARGA', 'KEP. KELUARGA DAN SELURUH ANGG. KELUARGA', 'KEP. KELUARGA DAN SEBAGIAN. ANGG. KELUARGA', 'ANGG. KELUARGA']},
                {'name': 'anggota_pindah', 'label': 'Sebutkan siapa saja yang pindah', 'type': 'textarea', 'required': False},
                {'name': 'tanggal_pindah', 'label': 'Tanggal Pindah', 'type': 'date', 'required': True},
                {'name': 'keterangan', 'label': 'Keterangan', 'type': 'textarea', 'required': False}
            ]
        },
        'surat_miskin': {
            'message': f'Baik{name_part}, untuk membuat surat keterangan tidak mampu, silakan isi form berikut:\n\n(Catatan: Ketik "batal" jika Anda ingin membatalkan pengisian formulir)',
            'form_fields': [
                {'name': 'nik', 'label': 'NIK', 'type': 'text', 'required': True},
                {'name': 'nama', 'label': 'Nama Lengkap', 'type': 'text', 'required': True},
                {'name': 'keperluan', 'label': 'Keperluan', 'type': 'textarea', 'required': True}
            ]
        },
        'surat_pengantar': {
            'message': f'Baik{name_part}, untuk membuat surat keterangan pengantar, silakan isi form berikut:\n\n(Catatan: Ketik "batal" jika Anda ingin membatalkan pengisian formulir)',
            'form_fields': [
                {'name': 'nik', 'label': 'NIK', 'type': 'text', 'required': True},
                {'name': 'nama', 'label': 'Nama Lengkap', 'type': 'text', 'required': True},
                {'name': 'keperluan', 'label': 'Keperluan', 'type': 'textarea', 'required': True},
                {'name': 'keterangan', 'label': 'Keterangan', 'type': 'textarea', 'required': False}
            ]
        }
    }

    config = form_configs.get(form_type)
    if config:
        return {
            'status': 'success',
            'message': config['message'],
            'intent': form_type,
            'confidence': 1.0,
            'show_form': True,
            'form_type': form_type,
            'form_fields': config['form_fields']
        }

def generate_requirement_info(request_type, context):
    """Generate informasi syarat dengan konteks personal"""
    name_part = f" {context.name}" if context.name else ""

    if request_type == "surat_miskin":
        response = f"Baik{name_part}, berikut informasi lengkap tentang Surat Keterangan Tidak Mampu (SKTM):\n\n"
        response += "**Kriteria yang layak:**\n"
        criteria_list = "\n".join([f"• {kriteria}" for kriteria in knowledge_base["surat_keterangan_tidak_mampu"]["kriteria_layak"]])
        response += criteria_list
        response += "\n\n**Dokumen yang diperlukan:**\n"
        doc_list = "\n".join([f"• {dok}" for dok in knowledge_base["surat_keterangan_tidak_mampu"]["syarat_dokumen"]])
        response += doc_list
        response += f"\n\nApakah sudah memenuhi kriteria ini{name_part}? Jika ya, ketik 'lanjut' untuk mengisi formulir."
    elif request_type == "surat_pindah":
        response = f"Baik{name_part}, berikut informasi lengkap tentang Surat Pindah:\n\n"
        response += "**Dokumen yang diperlukan:**\n"
        doc_list = "\n".join([f"• {dok}" for dok in knowledge_base["surat_pindah"]["syarat_dokumen"]])
        response += doc_list
        response += "\n\n**Alasan yang valid:**\n"
        reason_list = "\n".join([f"• {alasan}" for alasan in knowledge_base["surat_pindah"]["alasan_valid"]])
        response += reason_list
        response += f"\n\nApakah dokumen sudah siap{name_part}? Jika ya, ketik 'lanjut' untuk mengisi formulir."
    else:
        response = "Informasi syarat tidak tersedia untuk jenis surat ini."
    return {
        'status': 'success',
        'message': response,
        'intent': 'requirement_info',
        'confidence': 1.0
    }

def check_letter_status(queue_number):
    if not (queue_number and (queue_number.startswith('DESA-') or re.match(r'^\d+$', queue_number))):
        return {
            'status': 'error',
            'message': f'Format nomor antrian tidak valid. Gunakan format DESA-XXXXXXXX'
        }

    logger.info(f"Menerima permintaan cek status untuk nomor: {queue_number}")

    statuses = {
        "1": "sedang diproses",
        "2": "menunggu verifikasi",
        "3": "selesai dan dapat diambil",
        "DESA-202505050001": "sedang diproses",
        "DESA-202505050002": "menunggu verifikasi",
        "DESA-202505050003": "selesai dan dapat diambil",
    }

    admin_notes = {
        "DESA-202505050001": "Menunggu verifikasi data dari RT",
        "DESA-202505050002": "Dokumen sedang ditandatangani Kepala Desa",
        "DESA-202505050003": "Surat sudah siap diambil, harap bawa KTP asli",
    }

    status = statuses.get(str(queue_number).upper(), "tidak ditemukan")
    notes = admin_notes.get(str(queue_number).upper(), "")
    if status == "tidak ditemukan":
        return {
            'status': 'error',
            'message': f'Surat dengan nomor antrian {queue_number} tidak ditemukan.'
        }

    logger.info(f"Status surat dengan nomor {queue_number}: {status}")
    logger.info(f"Catatan admin untuk nomor {queue_number}: {notes}")

    message = f'Status surat dengan nomor antrian {queue_number} adalah: {status}'
    if notes:
        message += f'\n\nCatatan admin: {notes}'

    return {
        'status': 'success',
        'message': message,
        'letter_status': status,
        'admin_notes': notes
    }

def generate_queue_number():
    prefix = "DESA-" + datetime.now().strftime("%Y%m%d")
    suffix = np.random.randint(1, 9999)
    queue_number = f"{prefix}{suffix:04d}"
    logger.info(f"Nomor antrian baru dibuat: {queue_number}")
    return queue_number

def save_form_data(form_type, form_data, queue_number):

    logger.info(f"Menyimpan {form_type} dengan nomor antrian {queue_number}: {form_data}")
    return True

if __name__ == '__main__':
    evaluation_results = evaluate_model()
    logger.info("Hasil evaluasi model:")
    logger.info(f"Akurasi: {evaluation_results['accuracy']:.4f}")
    port = int(os.environ.get('PORT', 5001))
    debug = os.environ.get('FLASK_DEBUG', 'True').lower() == 'true'
    logger.info(f"Server NLP dijalankan pada port {port} dengan debug={debug}")
    logger.info(f"Model terlatih dengan {sum(len(phrases) for phrases in intents.values())} frasa")
    app.run(host='0.0.0.0', port=port, debug=debug)
