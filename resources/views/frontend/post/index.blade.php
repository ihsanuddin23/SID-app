@extends('frontend.master')
@section('content')
    <!-- Page Title -->
    <div class="page-title">
        <div class="container d-lg-flex justify-content-between align-items-center">
            <h1 class="mb-2 mb-lg-0">{{ $post->kategori->title ?? 'Kategori tidak ditemukan' }}</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li class="current">Single Post</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="container">
        <div class="row">

            <div class="col-lg-8">

                <!-- Blog Details Section -->
                <section id="blog-details" class="blog-details section">
                    <div class="container">

                        <article class="article">

                            <div class="post-img">
                                <img src="{{ asset('storage/' . $post->gambar) }}" alt="" class="img-fluid"
                                    style="width: 100%; height: 550px; object-fit: cover; border-radius: 8px;">
                            </div>
                            @if ($showInfoCard)
                                <div class="info-cards-section">
                                    <div class="container">
                                        <div class="row g-4">
                                            <!-- Produk/Usaha Card -->
                                            <div class="col-lg-4 col-md-6">
                                                <div class="info-card-modern">
                                                    <div class="card-icon blue">
                                                        <i class="fas fa-store"></i>
                                                    </div>
                                                    <div class="card-content">
                                                        <h6 class="card-label">Produk / Usaha</h6>
                                                        <p class="card-value">{{ $post->produk_usaha }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Pengelola Usaha Card -->
                                            <div class="col-lg-4 col-md-6">
                                                <div class="info-card-modern">
                                                    <div class="card-icon green">
                                                        <i class="fas fa-user-tie"></i>
                                                    </div>
                                                    <div class="card-content">
                                                        <h6 class="card-label">Pengelola Usaha</h6>
                                                        <p class="card-value">{{ $post->pengelola_usaha }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Kontak Pengelola Card -->
                                            <div class="col-lg-4 col-md-6">
                                                <div class="info-card-modern">
                                                    <div class="card-icon cyan">
                                                        <i class="fas fa-phone-alt"></i>
                                                    </div>
                                                    <div class="card-content">
                                                        <h6 class="card-label">Kontak Pengelola</h6>
                                                        <p class="card-value">{{ $post->kontak_pengelola }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <style>
                                .info-cards-section {
                                    margin: 3rem 0;
                                }

                                .info-card-modern {
                                    background: #2a2a2a;
                                    border-radius: 20px;
                                    padding: 2rem;
                                    display: flex;
                                    align-items: flex-start;
                                    gap: 1.5rem;
                                    height: 100%;
                                    transition: transform 0.2s ease;
                                }

                                .info-card-modern:hover {
                                    transform: translateY(-2px);
                                }

                                .card-icon {
                                    width: 60px;
                                    height: 60px;
                                    border-radius: 16px;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    flex-shrink: 0;
                                }

                                .card-icon.blue {
                                    background: #3b82f6;
                                }

                                .card-icon.green {
                                    background: #10b981;
                                }

                                .card-icon.cyan {
                                    background: #06b6d4;
                                }

                                .card-icon i {
                                    font-size: 24px;
                                    color: white;
                                }

                                .card-content {
                                    flex: 1;
                                    min-width: 0;
                                }

                                .card-label {
                                    color: #ffffff;
                                    font-size: 1.1rem;
                                    font-weight: 600;
                                    margin: 0 0 0.5rem 0;
                                    line-height: 1.3;
                                }

                                .card-value {
                                    color: #a1a1aa;
                                    font-size: 0.95rem;
                                    margin: 0;
                                    line-height: 1.5;
                                    word-wrap: break-word;
                                }

                                /* Responsive */
                                @media (max-width: 768px) {
                                    .info-card-modern {
                                        padding: 1.5rem;
                                        gap: 1rem;
                                    }

                                    .card-icon {
                                        width: 50px;
                                        height: 50px;
                                    }

                                    .card-icon i {
                                        font-size: 20px;
                                    }

                                    .card-label {
                                        font-size: 1rem;
                                    }

                                    .card-value {
                                        font-size: 0.9rem;
                                    }
                                }

                                @media (max-width: 576px) {
                                    .info-cards-section {
                                        margin: 2rem 0;
                                    }

                                    .info-card-modern {
                                        padding: 1.25rem;
                                    }
                                }
                            </style>
                            <h2 class="title">{{ ucwords(strtolower($post->judul)) }}
                            </h2>

                            <div class="meta-top">
                                <ul>
                                    <li class="d-flex align-items-center"><i class="bi bi-person"></i> <a
                                            href="blog-details.html">{{ $post->user->name ?? 'Guest' }}</a></li>
                                    <li class="d-flex align-items-center"><i class="bi bi-clock"></i> <a
                                            href="blog-details.html"><time
                                                datetime="2020-01-01">{{ $post->created_at->translatedFormat('d F Y') }}</time></a>
                                    </li>
                                    <li class="d-flex align-items-center">
                                        <i class="bi bi-chat-dots"></i>
                                        <span>{{ $post->comments->count() }} Komentar</span>
                                    </li>
                                </ul>
                            </div>
                            <!-- End meta top -->

                            <div class="content">
                                <p>{!! strip_tags($post->konten, '<p><b><i><strong><ul><ol><li><u><em><br><blockquote><a>') !!}
                                </p>
                            </div>
                            <!-- End post content -->
                            <!-- Tambahkan gambar1, gambar2, gambar3 di bawah konten -->
                            <div class="additional-images mt-4">
                                <div class="row">
                                    @if ($post->gambar1)
                                        <div class="col-12 text-center mb-3">
                                            <div
                                                style="width: 100%; max-width: 800px; height: auto; aspect-ratio: 16/9; background-color: #060606; display: flex; align-items: center; justify-content: center; margin: 0 auto; border-radius: 8px; overflow: hidden;">
                                                <img src="{{ asset('storage/' . $post->gambar1) }}" alt="Gambar 1"
                                                    class="img-fluid"
                                                    style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                            </div>
                                            <p class="mt-2"><strong>Gambar 1</strong></p>
                                        </div>
                                    @endif
                                    @if ($post->gambar2)
                                        <div class="col-12 text-center mb-3">
                                            <div
                                                style="width: 100%; max-width: 800px; height: auto; aspect-ratio: 16/9; background-color: #060606; display: flex; align-items: center; justify-content: center; margin: 0 auto; border-radius: 8px; overflow: hidden;">
                                                <img src="{{ asset('storage/' . $post->gambar2) }}" alt="Gambar 2"
                                                    class="img-fluid"
                                                    style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                            </div>
                                            <p class="mt-2"><strong>Gambar 2</strong></p>
                                        </div>
                                    @endif
                                    @if ($post->gambar3)
                                        <div class="col-12 text-center">
                                            <div
                                                style="width: 100%; max-width: 800px; height: auto; aspect-ratio: 16/9; background-color: #060606; display: flex; align-items: center; justify-content: center; margin: 0 auto; border-radius: 8px; overflow: hidden;">
                                                <img src="{{ asset('storage/' . $post->gambar3) }}" alt="Gambar 3"
                                                    class="img-fluid"
                                                    style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                            </div>
                                            <p class="mt-2"><strong>Gambar 3</strong></p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="meta-bottom">
                                <i class="bi bi-folder"></i>
                                <ul class="cats">
                                    <li>
                                        <a href="{{ route('frontend.kategori', $post->kategori->slug ?? '#') }}">
                                            {{ $post->kategori->title ?? 'Kategori tidak ditemukan' }}
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <!-- End meta bottom -->

                        </article>

                    </div>
                </section>
                <!-- /Blog Details Section -->

                <!-- Blog Comments Section -->
                <section id="blog-comments" class="blog-comments section">
                    <div class="container">
                        @if ($post->enable_comment)
                            <h4 class="comments-count">
                                {{ $post->comments()->where('is_approved', true)->count() }} Komentar
                            </h4>
                        @endif

                        @foreach ($post->comments()->where('is_approved', true)->whereNull('parent_id')->latest()->get() as $comment)
                            <div id="comment-{{ $comment->id }}" class="comment"
                                style="margin-bottom: 10px; padding-bottom: 5px;">
                                <div class="d-flex">
                                    <div class="comment-img">
                                        <i class="fas fa-user-circle" style="font-size: 40px; color: #ccc;"></i>
                                    </div>
                                    <div>
                                        <h5>
                                            <a href="#">{{ $comment->name }}</a>
                                            <a href="#" class="reply"
                                                onclick="showReplyForm({{ $comment->id }}, event)">
                                                <i class="bi bi-reply-fill"></i> Balas
                                            </a>
                                        </h5>
                                        <time datetime="{{ $comment->created_at }}">
                                            {{ $comment->created_at->diffForHumans() }}
                                        </time>
                                        <p>{{ $comment->comment }}</p>
                                    </div>
                                </div>

                                <!-- Nested replies level 1 -->
                                @foreach ($comment->replies()->where('is_approved', true)->orderBy('created_at', 'asc')->get() as $reply)
                                    <div id="comment-reply-{{ $reply->id }}" class="comment ms-4 mt-2">
                                        <div class="d-flex">
                                            <div class="comment-img">
                                                <i class="fas fa-user-circle" style="font-size: 40px; color: #ccc;"></i>
                                            </div>
                                            <div>
                                                <h5>
                                                    <a href="#">{{ $reply->name }}</a>
                                                    <a href="#" class="reply"
                                                        onclick="showReplyForm({{ $reply->id }}, event)">
                                                        <i class="bi bi-reply-fill"></i> Balas
                                                    </a>
                                                    <span class="comment-reply-time">
                                                        {{ $reply->created_at->diffForHumans() }}
                                                    </span>
                                                </h5>
                                                <p>{{ $reply->comment }}</p>
                                            </div>
                                        </div>

                                        <!-- Form Balasan untuk Nested Reply level 1 -->
                                        <div id="reply-form-{{ $reply->id }}" class="reply-form ms-4 mt-2"
                                            style="display: none;">
                                            <section class="comment-form section">
                                                <div class="container">
                                                    <form action="{{ route('frontend.comments.store') }}" method="POST">
                                                        @csrf
                                                        <h4>Reply to Comment</h4>
                                                        <p>Your email address will not be published. Required fields are
                                                            marked *</p>

                                                        <input type="hidden" name="post_id"
                                                            value="{{ $post->id }}">
                                                        <input type="hidden" name="parent_id"
                                                            value="{{ $reply->id }}">

                                                        <div class="row">
                                                            <div class="col-md-6 form-group">
                                                                <input name="name" type="text" class="form-control"
                                                                    placeholder="Your Name*" required>
                                                            </div>
                                                            <div class="col-md-6 form-group">
                                                                <input name="email" type="email" class="form-control"
                                                                    placeholder="Your Email*" required>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col form-group">
                                                                <textarea name="comment" class="form-control" placeholder="Your Reply*" required></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="text-center d-flex gap-2">
                                                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                                                <i class="bi bi-reply-fill"></i> Reply
                                                            </button>
                                                            <button type="button" class="btn btn-secondary btn-lg w-100"
                                                                onclick="hideReplyForm({{ $reply->id }}, event)">
                                                                <i class="bi bi-x-circle-fill"></i> Batal
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </section>
                                        </div>

                                        <!-- Nested replies level 2 (balasan untuk nested reply) -->
                                        @foreach ($reply->replies()->where('is_approved', true)->orderBy('created_at', 'asc')->get() as $nestedReply)
                                            <div id="comment-nested-reply-{{ $nestedReply->id }}"
                                                class="comment ms-4 mt-2">
                                                <div class="d-flex">
                                                    <div class="comment-img">
                                                        <i class="fas fa-user-circle"
                                                            style="font-size: 40px; color: #ccc;"></i>
                                                    </div>
                                                    <div>
                                                        <h5>
                                                            <a href="#">{{ $nestedReply->name }}</a>

                                                            <span class="comment-reply-time">
                                                                {{ $nestedReply->created_at->diffForHumans() }}
                                                            </span>
                                                        </h5>
                                                        <p>{{ $nestedReply->comment }}</p>
                                                    </div>
                                                </div>

                                                <!-- Form Balasan untuk Nested Reply level 2 -->
                                                <div id="reply-form-{{ $nestedReply->id }}" class="reply-form ms-4 mt-2"
                                                    style="display: none;">
                                                    <section class="comment-form section">
                                                        <div class="container">
                                                            <form action="{{ route('frontend.comments.store') }}"
                                                                method="POST">
                                                                @csrf
                                                                <h4>Reply to Comment</h4>
                                                                <p>Your email address will not be published. Required fields
                                                                    are marked *</p>

                                                                <input type="hidden" name="post_id"
                                                                    value="{{ $post->id }}">
                                                                <input type="hidden" name="parent_id"
                                                                    value="{{ $nestedReply->id }}">

                                                                <div class="row">
                                                                    <div class="col-md-6 form-group">
                                                                        <input name="name" type="text"
                                                                            class="form-control" placeholder="Your Name*"
                                                                            required>
                                                                    </div>
                                                                    <div class="col-md-6 form-group">
                                                                        <input name="email" type="email"
                                                                            class="form-control" placeholder="Your Email*"
                                                                            required>
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col form-group">
                                                                        <textarea name="comment" class="form-control" placeholder="Your Reply*" required></textarea>
                                                                    </div>
                                                                </div>

                                                                <div class="text-center d-flex gap-2">
                                                                    <button type="submit"
                                                                        class="btn btn-primary btn-lg w-100">
                                                                        <i class="bi bi-reply-fill"></i> Reply
                                                                    </button>
                                                                    <button type="button"
                                                                        class="btn btn-secondary btn-lg w-100"
                                                                        onclick="hideReplyForm({{ $nestedReply->id }}, event)">
                                                                        <i class="bi bi-x-circle-fill"></i> Batal
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </section>
                                                </div>
                                            </div>
                                        @endforeach
                                        <!-- End Nested replies level 2 -->

                                    </div>
                                @endforeach

                                <!-- Reply Form untuk komentar utama -->
                                <div id="reply-form-{{ $comment->id }}" class="reply-form ms-4 mt-2"
                                    style="display: none;">
                                    <section class="comment-form section">
                                        <div class="container">
                                            <form action="{{ route('frontend.comments.store') }}" method="POST">
                                                @csrf
                                                <h4>Reply to Comment</h4>
                                                <p>Your email address will not be published. Required fields are marked *
                                                </p>

                                                <input type="hidden" name="post_id" value="{{ $post->id }}">
                                                <input type="hidden" name="parent_id" value="{{ $comment->id }}">

                                                <div class="row">
                                                    <div class="col-md-6 form-group">
                                                        <input name="name" type="text" class="form-control"
                                                            placeholder="Your Name*" required>
                                                    </div>
                                                    <div class="col-md-6 form-group">
                                                        <input name="email" type="email" class="form-control"
                                                            placeholder="Your Email*" required>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col form-group">
                                                        <textarea name="comment" class="form-control" placeholder="Your Reply*" required></textarea>
                                                    </div>
                                                </div>

                                                <div class="text-center d-flex gap-2">
                                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                                        <i class="bi bi-reply-fill"></i> Reply
                                                    </button>
                                                    <button type="button" class="btn btn-secondary btn-lg w-100"
                                                        onclick="hideReplyForm({{ $comment->id }}, event)">
                                                        <i class="bi bi-x-circle-fill"></i> Batal
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </section>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <!-- /Blog Comments Section -->

                <!-- Comment Form Section -->
                @if ($post->enable_comment)
                    <section id="comment-form" class="comment-form section">
                        <div class="container">
                            <form action="{{ route('frontend.comments.store') }}" method="POST">
                                @csrf
                                <h4>Post Comment</h4>
                                <p>Your email address will not be published. Required fields are marked *</p>

                                <input type="hidden" name="post_id" value="{{ $post->id }}">

                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <input name="name" type="text" class="form-control"
                                            placeholder="Your Name*" required>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <input name="email" type="email" class="form-control"
                                            placeholder="Your Email*" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col form-group">
                                        <textarea name="comment" class="form-control" placeholder="Your Comment*" required></textarea>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">Post Comment</button>
                                </div>
                            </form>
                        </div>
                    </section>
                @endif
                <!-- /Comment Form Section -->
            </div>

            <div class="col-lg-4 sidebar">

                <div class="widgets-container">

                    <!-- populer Posts Widget -->
                    <div class="populer-posts-widget widget-item">
                        <h3 class="widget-title">Postingan Populer</h3>

                        @foreach ($populer as $post)
                            <div class="post-item d-flex mb-4">
                                <img src="{{ asset('storage/' . $post->gambar) }}" alt="" class="flex-shrink-0"
                                    style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                                <div class="ms-3">
                                    <h4><a
                                            href="{{ route('frontend.posting', $post->slug) }}">{{ strtolower(Str::limit($post->judul, 15)) }}</a>
                                    </h4>
                                    <time
                                        datetime="{{ $post->created_at->toDateString() }}">{{ $post->created_at->translatedFormat('d F Y') }}</time>
                                    <span>{{ $post->views }} views</span> |
                                    <span>{{ $post->kategori->title ?? 'Kategori tidak ditemukan' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <!-- Kategori Widget -->
                    <div class="kategori-widget widget-item">
                        <h3 class="widget-title">Kategori</h3>
                        <ul class="list-group">
                            @foreach ($categories as $kategori)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <a href="{{ route('frontend.kategori', $kategori->slug) }}"
                                        class="text-decoration-none">
                                        <strong>{{ ucwords($kategori->title) }}</strong>
                                    </a>
                                    <span class="badge bg-primary rounded-pill">{{ $kategori->posts_count }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>


                </div>
            </div>
        </div>
    </div>
    <script>
        function showReplyForm(commentId, event) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }

            var mainForm = document.getElementById("comment-form");
            if (mainForm) {
                mainForm.style.display = "none";
            }

            document.querySelectorAll(".reply-form").forEach(form => {
                form.style.display = "none";
            });
            var replyForm = document.getElementById("reply-form-" + commentId);
            if (replyForm) {
                replyForm.style.display = "block";
            } else {
                console.error("Form dengan id reply-form-" + commentId + " tidak ditemukan.");
            }
        }

        function hideReplyForm(commentId, event) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }
            var replyForm = document.getElementById("reply-form-" + commentId);
            if (replyForm) {
                replyForm.style.display = "none";
            }
            // Tampilkan kembali form utama jika diperlukan
            var mainForm = document.getElementById("comment-form");
            if (mainForm) {
                mainForm.style.display = "block";
            }
        }
    </script>

    <!-- End Page Title -->
@endsection
