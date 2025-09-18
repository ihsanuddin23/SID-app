@extends('frontend.master')
@section('content')
    <main class="main">
        <div class="container"
            style="max-width: 1200px; margin: 0 auto; background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div class="header" style="text-align: center; margin-bottom: 30px;">
                <h1 style="color: #333; margin-bottom: 10px;">Model Evaluation Dashboard</h1>
                <p>Visualisasi hasil evaluasi model NLP Naive Bayes untuk chatbot Desa Cikedokan</p>
            </div>

            <div class="tabs" style="display: flex; margin-bottom: 20px; border-bottom: 1px solid #dee2e6;">
                <button id="tab-metrics" class="tab-button active"
                    style="padding: 10px 15px; border: none; background: none; cursor: pointer; font-weight: bold; color: #007bff; border-bottom: 2px solid #007bff;">
                    Metrics & Confusion Matrix
                </button>
                {{-- <button id="tab-bleu" class="tab-button"
                    style="padding: 10px 15px; border: none; background: none; cursor: pointer; font-weight: normal; color: #6c757d;">
                    BLEU Score
                </button> --}}
            </div>

            <div class="settings"
                style="margin-bottom: 20px; background-color: #f8f9fa; padding: 15px; border-radius: 8px;">
                <h3>Pengaturan API</h3>
                <div id="metrics-settings">
                    <div class="input-group" style="display: flex; align-items: center; margin-bottom: 10px;">
                        <label for="apiUrl" style="width: 120px; font-weight: bold;">URL API Metrics:</label>
                        <input type="text" id="apiUrl" value="http://localhost:5001/api/model_evaluation"
                            placeholder="Masukkan URL endpoint API"
                            style="flex: 1; padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">
                    </div>
                    <button id="loadButton"
                        style="background-color: #007bff; border: none; color: white; padding: 8px 16px; border-radius: 4px; cursor: pointer;">Muat
                        Data Metrics</button>
                </div>
                <div id="bleu-settings" style="display: none;">
                    <div class="input-group" style="display: flex; align-items: center; margin-bottom: 10px;">
                        <label for="bleuApiUrl" style="width: 120px; font-weight: bold;">URL API BLEU:</label>
                        <input type="text" id="bleuApiUrl" value="http://localhost:5001/api/bleu_score"
                            placeholder="Masukkan URL endpoint API BLEU"
                            style="flex: 1; padding: 8px; border: 1px solid #ced4da; border-radius: 4px;">
                    </div>
                    <button id="loadBleuButton"
                        style="background-color: #007bff; border: none; color: white; padding: 8px 16px; border-radius: 4px; cursor: pointer;">Muat
                        Data BLEU</button>
                </div>
            </div>

            <div id="loading" class="loading" style="text-align: center; padding: 50px; font-size: 18px; color: #6c757d;">
                Memuat data evaluasi model...
            </div>

            <div id="error" class="error"
                style="display: none; text-align: center; padding: 20px; color: #dc3545; background-color: #f8d7da; border-radius: 4px; margin-bottom: 20px;">
            </div>

            <div id="dashboard" style="display: none;">
                <!-- Metrics Dashboard -->
                <div id="metrics-content">
                    <div class="metrics-summary"
                        style="display: flex; justify-content: space-around; margin-bottom: 30px; flex-wrap: wrap;">
                        <div class="metric-card"
                            style="background-color: #f9f9f9; padding: 20px; border-radius: 8px; text-align: center; min-width: 200px; margin: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                            <div class="metric-value" id="accuracy"
                                style="font-size: 24px; font-weight: bold; color: #2c7be5;">0%</div>
                            <div class="metric-label" style="color: #6c757d; font-size: 14px;">Akurasi Model</div>
                        </div>
                        <div class="metric-card"
                            style="background-color: #f9f9f9; padding: 20px; border-radius: 8px; text-align: center; min-width: 200px; margin: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                            <div class="metric-value" id="avg-precision"
                                style="font-size: 24px; font-weight: bold; color: #2c7be5;">0%</div>
                            <div class="metric-label" style="color: #6c757d; font-size: 14px;">Rata-rata Precision</div>
                        </div>
                        <div class="metric-card"
                            style="background-color: #f9f9f9; padding: 20px; border-radius: 8px; text-align: center; min-width: 200px; margin: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                            <div class="metric-value" id="avg-recall"
                                style="font-size: 24px; font-weight: bold; color: #2c7be5;">0%</div>
                            <div class="metric-label" style="color: #6c757d; font-size: 14px;">Rata-rata Recall</div>
                        </div>
                        <div class="metric-card"
                            style="background-color: #f9f9f9; padding: 20px; border-radius: 8px; text-align: center; min-width: 200px; margin: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                            <div class="metric-value" id="avg-f1"
                                style="font-size: 24px; font-weight: bold; color: #2c7be5;">0%</div>
                            <div class="metric-label" style="color: #6c757d; font-size: 14px;">Rata-rata F1-Score</div>
                        </div>
                    </div>

                    <h2 class="chart-title" style="margin: 20px 0 10px; color: #333; text-align: center;">Performa Model per
                        Intent (Precision, Recall, F1-Score)</h2>
                    <div class="chart-container"
                        style="margin-bottom: 40px; height: 400px; width: 100%; max-width: 1200px;">
                        <canvas id="metricsChart"></canvas>
                    </div>

                    <h2 class="chart-title" style="margin: 20px 0 10px; color: #333; text-align: center;">Confusion Matrix
                    </h2>
                    <div class="chart-container" style="margin-bottom: 40px; height: 400px;">
                        <canvas id="confusionMatrix"></canvas>
                    </div>
                </div>

                <!-- BLEU Score Dashboard -->
                <div id="bleu-content" style="display: none;">
                    <div class="metrics-summary"
                        style="display: flex; justify-content: space-around; margin-bottom: 30px; flex-wrap: wrap;">
                        <div class="metric-card"
                            style="background-color: #f9f9f9; padding: 20px; border-radius: 8px; text-align: center; min-width: 200px; margin: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                            <div class="metric-value" id="bleu-1"
                                style="font-size: 24px; font-weight: bold; color: #2c7be5;">0%</div>
                            <div class="metric-label" style="color: #6c757d; font-size: 14px;">BLEU-1 Score</div>
                        </div>
                        <div class="metric-card"
                            style="background-color: #f9f9f9; padding: 20px; border-radius: 8px; text-align: center; min-width: 200px; margin: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                            <div class="metric-value" id="bleu-2"
                                style="font-size: 24px; font-weight: bold; color: #2c7be5;">0%</div>
                            <div class="metric-label" style="color: #6c757d; font-size: 14px;">BLEU-2 Score</div>
                        </div>
                        <div class="metric-card"
                            style="background-color: #f9f9f9; padding: 20px; border-radius: 8px; text-align: center; min-width: 200px; margin: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                            <div class="metric-value" id="bleu-3"
                                style="font-size: 24px; font-weight: bold; color: #2c7be5;">0%</div>
                            <div class="metric-label" style="color: #6c757d; font-size: 14px;">BLEU-3 Score</div>
                        </div>
                        <div class="metric-card"
                            style="background-color: #f9f9f9; padding: 20px; border-radius: 8px; text-align: center; min-width: 200px; margin: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                            <div class="metric-value" id="bleu-4"
                                style="font-size: 24px; font-weight: bold; color: #2c7be5;">0%</div>
                            <div class="metric-label" style="color: #6c757d; font-size: 14px;">BLEU-4 Score</div>
                        </div>
                        <div class="metric-card"
                            style="background-color: #f9f9f9; padding: 20px; border-radius: 8px; text-align: center; min-width: 200px; margin: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                            <div class="metric-value" id="bleu-cumulative"
                                style="font-size: 24px; font-weight: bold; color: #2c7be5;">0%</div>
                            <div class="metric-label" style="color: #6c757d; font-size: 14px;">Cumulative BLEU</div>
                        </div>
                    </div>

                    <h2 class="chart-title" style="margin: 20px 0 10px; color: #333; text-align: center;">BLEU Scores
                        Overview</h2>
                    <div class="chart-container"
                        style="margin-bottom: 40px; height: 300px; width: 100%; max-width: 1200px;">
                        <canvas id="bleuOverviewChart"></canvas>
                    </div>

                    <h2 class="chart-title" style="margin: 20px 0 10px; color: #333; text-align: center;">BLEU Score per
                        Intent</h2>
                    <div class="chart-container"
                        style="margin-bottom: 40px; height: 400px; width: 100%; max-width: 1200px;">
                        <canvas id="bleuPerIntentChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pastikan Chart.js sudah dimuat -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>


        <script>
            // Fungsi untuk memformat persentase
            function formatPercent(value) {
                return (value * 100).toFixed(2) + '%';
            }

            // Fungsi untuk mendapatkan warna berdasarkan indeks
            function getColors(count) {
                const colors = [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)',
                    'rgba(255, 159, 64, 0.7)',
                    'rgba(199, 199, 199, 0.7)',
                    'rgba(83, 102, 255, 0.7)',
                    'rgba(40, 159, 64, 0.7)',
                    'rgba(210, 199, 199, 0.7)',
                ];
                return Array(count).fill().map((_, i) => colors[i % colors.length]);
            }

            // Variabel untuk menyimpan referensi ke charts
            let metricsChart = null;
            let confusionMatrixChart = null;
            let bleuOverviewChart = null;
            let bleuPerIntentChart = null;

            // Fungsi untuk menampilkan barchart metrik
            function renderMetricsChart(data) {
                // Destroy chart sebelumnya jika ada
                if (metricsChart) {
                    metricsChart.destroy();
                }

                const intents = Object.keys(data.class_metrics);
                const precision = intents.map(intent => data.class_metrics[intent].precision);
                const recall = intents.map(intent => data.class_metrics[intent].recall);
                const f1Scores = intents.map(intent => data.class_metrics[intent]['f1-score']);

                const ctx = document.getElementById('metricsChart').getContext('2d');
                metricsChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: intents,
                        datasets: [{
                                label: 'Precision',
                                data: precision,
                                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 1
                            },
                            {
                                label: 'Recall',
                                data: recall,
                                backgroundColor: 'rgba(255, 99, 132, 0.7)',
                                borderColor: 'rgba(255, 99, 132, 1)',
                                borderWidth: 1
                            },
                            {
                                label: 'F1-Score',
                                data: f1Scores,
                                backgroundColor: 'rgba(255, 206, 86, 0.7)',
                                borderColor: 'rgba(255, 206, 86, 1)',
                                borderWidth: 1
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 1,
                                ticks: {
                                    callback: function(value) {
                                        return formatPercent(value);
                                    }
                                }
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': ' + formatPercent(context.raw);
                                    }
                                }
                            },
                            datalabels: {
                                color: '#000',
                                font: {
                                    weight: 'bold',
                                    size: 9
                                },
                                formatter: function(value) {
                                    return formatPercent(value);
                                },
                                anchor: 'center',
                                align: 'center',
                                offset: 0
                            }
                        }
                    },
                    plugins: [ChartDataLabels]
                });
            }

            // Fungsi untuk menampilkan confusion matrix
            function renderConfusionMatrix(data) {
                // Destroy chart sebelumnya jika ada
                if (confusionMatrixChart) {
                    confusionMatrixChart.destroy();
                }

                if (!data.confusion_matrix || !data.confusion_matrix.length) {
                    return;
                }

                const intents = Object.keys(data.class_metrics);
                const ctx = document.getElementById('confusionMatrix').getContext('2d');

                // Flatten confusion matrix untuk heatmap
                const confusionData = [];
                const confusionMatrix = data.confusion_matrix;

                for (let i = 0; i < confusionMatrix.length; i++) {
                    for (let j = 0; j < confusionMatrix[i].length; j++) {
                        confusionData.push({
                            x: intents[j],
                            y: intents[i],
                            v: confusionMatrix[i][j]
                        });
                    }
                }

                confusionMatrixChart = new Chart(ctx, {
                    type: 'scatter',
                    data: {
                        datasets: [{
                            label: 'Confusion Matrix',
                            data: confusionData,
                            backgroundColor: function(context) {
                                const value = context.raw.v;
                                const max = Math.max(...confusionMatrix.flat());
                                const intensity = value / max;
                                return `rgba(54, 162, 235, ${intensity})`;
                            },
                            pointRadius: function(context) {
                                const value = context.raw.v;
                                const max = Math.max(...confusionMatrix.flat());
                                return 20 * Math.sqrt(value / max);
                            },
                            pointStyle: 'circle'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            x: {
                                type: 'category',
                                position: 'bottom',
                                title: {
                                    display: true,
                                    text: 'Predicted'
                                }
                            },
                            y: {
                                type: 'category',
                                position: 'left',
                                title: {
                                    display: true,
                                    text: 'ACTUAL'
                                },
                                reverse: true
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const data = context.raw;
                                        return `Actual: ${data.y}, Predicted: ${data.x}, Count: ${data.v}`;
                                    }
                                }
                            },
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }

            // Fungsi untuk update ringkasan metrik
            function updateMetricsSummary(data) {
                document.getElementById('accuracy').textContent = formatPercent(data.accuracy);

                // Menghitung rata-rata precision, recall, dan f1-score
                const metrics = Object.values(data.class_metrics);
                const avgPrecision = metrics.reduce((sum, m) => sum + m.precision, 0) / metrics.length;
                const avgRecall = metrics.reduce((sum, m) => sum + m.recall, 0) / metrics.length;
                const avgF1 = metrics.reduce((sum, m) => sum + m['f1-score'], 0) / metrics.length;

                document.getElementById('avg-precision').textContent = formatPercent(avgPrecision);
                document.getElementById('avg-recall').textContent = formatPercent(avgRecall);
                document.getElementById('avg-f1').textContent = formatPercent(avgF1);
            }

            // Fungsi untuk menampilkan chart BLEU overview
            function renderBleuOverviewChart(data) {
                // Destroy chart sebelumnya jika ada
                if (bleuOverviewChart) {
                    bleuOverviewChart.destroy();
                }

                const bleuScores = data.bleu_scores.corpus;
                const labels = ['BLEU-1', 'BLEU-2', 'BLEU-3', 'BLEU-4', 'Cumulative BLEU'];
                const values = [
                    bleuScores['bleu-1'],
                    bleuScores['bleu-2'],
                    bleuScores['bleu-3'],
                    bleuScores['bleu-4'],
                    bleuScores['cumulative']
                ];

                const ctx = document.getElementById('bleuOverviewChart').getContext('2d');
                bleuOverviewChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'BLEU Score',
                            data: values,
                            backgroundColor: 'rgba(75, 192, 192, 0.7)',
                            borderColor: 'rgba(75, 192, 192, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 1,
                                ticks: {
                                    callback: function(value) {
                                        return formatPercent(value);
                                    }
                                }
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': ' + formatPercent(context.raw);
                                    }
                                }
                            },
                            datalabels: {
                                color: '#000',
                                font: {
                                    weight: 'bold',
                                    size: 11
                                },
                                formatter: function(value) {
                                    return formatPercent(value);
                                },
                                anchor: 'center',
                                align: 'center',
                                offset: 0
                            }
                        }
                    },
                    plugins: [ChartDataLabels]
                });
            }

            // Fungsi untuk menampilkan chart BLEU per intent
            function renderBleuPerIntentChart(data) {
                // Destroy chart sebelumnya jika ada
                if (bleuPerIntentChart) {
                    bleuPerIntentChart.destroy();
                }

                const intentScores = data.bleu_scores.per_intent;
                const intents = Object.keys(intentScores);

                // Extract the BLEU scores for each intent
                const bleu1Scores = intents.map(intent => intentScores[intent]['bleu-1']);
                const bleu2Scores = intents.map(intent => intentScores[intent]['bleu-2']);
                const bleu3Scores = intents.map(intent => intentScores[intent]['bleu-3']);
                const bleu4Scores = intents.map(intent => intentScores[intent]['bleu-4']);
                const cumulativeScores = intents.map(intent => intentScores[intent]['cumulative']);

                const ctx = document.getElementById('bleuPerIntentChart').getContext('2d');
                bleuPerIntentChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: intents,
                        datasets: [{
                                label: 'BLEU-1',
                                data: bleu1Scores,
                                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 1
                            },
                            {
                                label: 'BLEU-2',
                                data: bleu2Scores,
                                backgroundColor: 'rgba(255, 99, 132, 0.7)',
                                borderColor: 'rgba(255, 99, 132, 1)',
                                borderWidth: 1
                            },
                            {
                                label: 'BLEU-3',
                                data: bleu3Scores,
                                backgroundColor: 'rgba(255, 206, 86, 0.7)',
                                borderColor: 'rgba(255, 206, 86, 1)',
                                borderWidth: 1
                            },
                            {
                                label: 'BLEU-4',
                                data: bleu4Scores,
                                backgroundColor: 'rgba(75, 192, 192, 0.7)',
                                borderColor: 'rgba(75, 192, 192, 1)',
                                borderWidth: 1
                            },
                            {
                                label: 'Cumulative',
                                data: cumulativeScores,
                                backgroundColor: 'rgba(153, 102, 255, 0.7)',
                                borderColor: 'rgba(153, 102, 255, 1)',
                                borderWidth: 1
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 1,
                                ticks: {
                                    callback: function(value) {
                                        return formatPercent(value);
                                    }
                                }
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': ' + formatPercent(context.raw);
                                    }
                                }
                            },
                            datalabels: {
                                display: false // Sembunyikan label untuk chart ini karena terlalu padat
                            }
                        }
                    },
                    plugins: [ChartDataLabels]
                });
            }

            // Fungsi untuk update ringkasan BLEU score
            function updateBleuSummary(data) {
                const bleuScores = data.bleu_scores.corpus;
                document.getElementById('bleu-1').textContent = formatPercent(bleuScores['bleu-1']);
                document.getElementById('bleu-2').textContent = formatPercent(bleuScores['bleu-2']);
                document.getElementById('bleu-3').textContent = formatPercent(bleuScores['bleu-3']);
                document.getElementById('bleu-4').textContent = formatPercent(bleuScores['bleu-4']);
                document.getElementById('bleu-cumulative').textContent = formatPercent(bleuScores['cumulative']);
            }

            // Fungsi utama untuk memuat data metrics
            async function loadMetricsData() {
                const apiUrl = document.getElementById('apiUrl').value;

                // Sembunyikan dashboard, tampilkan loading
                document.getElementById('dashboard').style.display = 'none';
                document.getElementById('loading').style.display = 'block';
                document.getElementById('error').style.display = 'none';

                try {
                    const response = await fetch(apiUrl);

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();

                    // Sembunyikan loading, tampilkan dashboard
                    document.getElementById('loading').style.display = 'none';
                    document.getElementById('dashboard').style.display = 'block';
                    document.getElementById('metrics-content').style.display = 'block';
                    document.getElementById('bleu-content').style.display = 'none';

                    // Render charts
                    updateMetricsSummary(data);
                    renderMetricsChart(data);
                    renderConfusionMatrix(data);

                } catch (error) {
                    console.error('Error loading metrics data:', error);
                    document.getElementById('loading').style.display = 'none';
                    const errorEl = document.getElementById('error');
                    errorEl.textContent = `Error: ${error.message}. Pastikan URL API benar dan server sedang berjalan.`;
                    errorEl.style.display = 'block';
                }
            }

            // Fungsi utama untuk memuat data BLEU
            async function loadBleuData() {
                const apiUrl = document.getElementById('bleuApiUrl').value;

                // Sembunyikan dashboard, tampilkan loading
                document.getElementById('dashboard').style.display = 'none';
                document.getElementById('loading').style.display = 'block';
                document.getElementById('error').style.display = 'none';

                try {
                    const response = await fetch(apiUrl);

                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }

                    const data = await response.json();

                    // Sembunyikan loading, tampilkan dashboard
                    document.getElementById('loading').style.display = 'none';
                    document.getElementById('dashboard').style.display = 'block';
                    document.getElementById('metrics-content').style.display = 'none';
                    document.getElementById('bleu-content').style.display = 'block';

                    // Render charts
                    updateBleuSummary(data);
                    renderBleuOverviewChart(data);
                    renderBleuPerIntentChart(data);

                } catch (error) {
                    console.error('Error loading BLEU data:', error);
                    document.getElementById('loading').style.display = 'none';
                    const errorEl = document.getElementById('error');
                    errorEl.textContent =
                        `Error: ${error.message}. Pastikan URL API untuk BLEU benar dan server sedang berjalan.`;
                    errorEl.style.display = 'block';
                }
            }

            // Switch tab function
            function switchTab(tabId) {
                // Hide all content
                document.getElementById('metrics-content').style.display = 'none';
                document.getElementById('bleu-content').style.display = 'none';
                document.getElementById('metrics-settings').style.display = 'none';
                document.getElementById('bleu-settings').style.display = 'none';

                // Remove active class from all tabs
                document.querySelectorAll('.tab-button').forEach(tab => {
                    tab.classList.remove('active');
                    tab.style.fontWeight = 'normal';
                    tab.style.color = '#6c757d';
                    tab.style.borderBottom = 'none';
                });

                // Set active tab and show relevant content
                if (tabId === 'tab-metrics') {
                    document.getElementById('metrics-content').style.display = 'block';
                    document.getElementById('metrics-settings').style.display = 'block';
                    document.getElementById('tab-metrics').classList.add('active');
                    document.getElementById('tab-metrics').style.fontWeight = 'bold';
                    document.getElementById('tab-metrics').style.color = '#007bff';
                    document.getElementById('tab-metrics').style.borderBottom = '2px solid #007bff';
                } else if (tabId === 'tab-bleu') {
                    document.getElementById('bleu-content').style.display = 'block';
                    document.getElementById('bleu-settings').style.display = 'block';
                    document.getElementById('tab-bleu').classList.add('active');
                    document.getElementById('tab-bleu').style.fontWeight = 'bold';
                    document.getElementById('tab-bleu').style.color = '#007bff';
                    document.getElementById('tab-bleu').style.borderBottom = '2px solid #007bff';
                }
            }

            // Inisialisasi event listener
            document.addEventListener('DOMContentLoaded', function() {
                // Loading otomatis saat halaman dimuat
                loadMetricsData();

                // Menambahkan event listener untuk tombol muat data
                document.getElementById('loadButton').addEventListener('click', loadMetricsData);
                document.getElementById('loadBleuButton').addEventListener('click', loadBleuData);

                // Menambahkan event listener untuk tab switching
                document.getElementById('tab-metrics').addEventListener('click', function() {
                    switchTab('tab-metrics');
                });
                document.getElementById('tab-bleu').addEventListener('click', function() {
                    switchTab('tab-bleu');
                });
            });
        </script>
    </main>
@endsection
