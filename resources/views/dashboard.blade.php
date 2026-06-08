@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <!-- =========================================
    HEADER
    ========================================= -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="greeting-text">
                Halo, Alie Yafie 👋
            </h1>
            <p class="greeting-subtitle">
                Selamat datang di Dashboard Ali
            </p>
        </div>
        
        <div class="d-flex align-items-center gap-3">
            <div id="footer-status" class="iot-status status-offline" style="font-size: 14px; padding: 6px 16px;">
                <span class="status-dot"></span>
                MQTT DISCONNECTED
            </div>
        </div>
    </div>

    <!-- =========================================
    IOT PANEL
    ========================================= -->
    <section class="mb-4">
        <h2 class="section-title">
            <i data-lucide="layout-grid" style="color: var(--primary);"></i>
            IoT Monitoring Panel
        </h2>

        <div class="iot-grid">
            <!-- =========================================
            SUHU
            ========================================= -->
            <article class="iot-card">
                <div class="iot-header">
                    <div class="iot-title">
                        <i data-lucide="thermometer"></i>
                        Suhu
                    </div>
                    <div id="temperature-status" class="iot-status status-offline">
                        <span class="status-dot"></span>
                        OFFLINE
                    </div>
                </div>

                <div class="sensor-value">
                    <span id="temperature-value">-</span>
                    <span class="sensor-unit">°C</span>
                </div>
                
                <p class="sensor-info">Sensor membaca temperatur realtime dari MQTT broker.</p>
            </article>

            <!-- =========================================
            KELEMBAPAN
            ========================================= -->
            <article class="iot-card">
                <div class="iot-header">
                    <div class="iot-title">
                        <i data-lucide="droplets"></i>
                        Kelembapan
                    </div>
                    <div id="humidity-status" class="iot-status status-offline">
                        <span class="status-dot"></span>
                        OFFLINE
                    </div>
                </div>

                <div class="sensor-value">
                    <span id="humidity-value">-</span>
                    <span class="sensor-unit">%</span>
                </div>

                <p class="sensor-info">Monitoring kelembapan ruangan berbasis sensor DHT.</p>
            </article>

            <!-- =========================================
            SERVO
            ========================================= -->
            <article class="iot-card">
                <div class="iot-header">
                    <div class="iot-title">
                        <i data-lucide="rotate-cw"></i>
                        Servo Control
                    </div>
                    <div class="iot-status status-online">
                        <span class="status-dot"></span>
                        ACTIVE
                    </div>
                </div>

                <div class="sensor-value" style="margin-bottom: 0;">
                    <span id="servo-angle-value">90</span>
                    <span class="sensor-unit">°</span>
                </div>

                <div style="margin-top: auto; padding-top: var(--space-2);">
                    <input id="servo-angle-slider" type="range" class="servo-slider" min="0" max="180" value="90" step="1">
                    <div class="d-flex justify-content-between" style="font-size: 12px; color: var(--on-surface-variant); font-family: var(--font-mono);">
                        <span>0°</span>
                        <span>180°</span>
                    </div>
                </div>
            </article>

            <!-- =========================================
            LCD
            ========================================= -->
            <article class="iot-card">
                <div class="iot-header">
                    <div class="iot-title">
                        <i data-lucide="message-square"></i>
                        LCD Message
                    </div>
                    <div class="iot-status status-online">
                        <span class="status-dot"></span>
                        READY
                    </div>
                </div>

                <form id="lcd-form" class="d-flex" style="flex-direction: column; height: 100%; display: flex; flex-direction: column; justify-content: flex-end;">
                    @csrf
                    <input id="lcd-input" type="text" class="lcd-input" placeholder="Ketik pesan LCD..." maxlength="100">
                    <button type="submit" class="btn-primary" style="width: 100%;">
                        <i data-lucide="send" style="width: 16px; height: 16px;"></i>
                        Kirim
                    </button>
                </form>
            </article>
        </div>
    </section>

    <!-- =========================================
    REALTIME CHART SECTION
    ========================================= -->
    <section class="mb-4">
        <article class="card">
            <h2 class="section-title">
                <i data-lucide="line-chart" style="color: var(--primary);"></i>
                Grafik Sensor Realtime
            </h2>
            <div style="width: 100%; height: 300px; position: relative;">
                <canvas id="sensorChart"></canvas>
            </div>
        </article>
    </section>

    <div class="d-flex gap-4" style="flex-wrap: wrap;">
        <!-- =========================================
        DEVICE TABLE
        ========================================= -->
        <section class="mb-4" style="flex: 2; min-width: 300px;">
            <article class="card" style="padding: 0; overflow: hidden; height: 100%;">
                <div class="d-flex justify-content-between align-items-center" style="padding: var(--space-4); border-bottom: 1px solid var(--surface-container);">
                    <div>
                        <h2 class="section-title" style="margin-bottom: 4px; font-size: 18px;">
                            Device Connected
                        </h2>
                        <p class="body-sm">Monitoring device yang terhubung melalui MQTT broker</p>
                    </div>
                    <div id="mqtt-status" class="iot-status status-offline">
                        <span class="status-dot"></span>
                        DISCONNECTED
                    </div>
                </div>

                <div class="data-table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th class="table-header">Device ID</th>
                                <th class="table-header">Status</th>
                                <th class="table-header">Topic</th>
                                <th class="table-header">Last Activity</th>
                            </tr>
                        </thead>
                        <tbody id="device-table-body">
                            <tr>
                                <td class="table-cell" colspan="4" style="text-align: center;">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </article>
        </section>

        <!-- =========================================
        RECENT ACTIVITY
        ========================================= -->
        <section class="mb-4" style="flex: 1; min-width: 300px;">
            <article class="card" style="padding: 0; overflow: hidden; height: 100%;">
                <div style="padding: var(--space-4); border-bottom: 1px solid var(--surface-container);">
                    <h2 class="section-title" style="margin-bottom: 0; font-size: 18px;">
                        Data Terbaru
                    </h2>
                </div>
                
                @if ($recentActivities && $recentActivities->count() > 0)
                    <ul style="list-style: none; margin: 0; padding: 0;">
                        @foreach ($recentActivities as $activity)
                            <li style="padding: var(--space-3) var(--space-4); border-bottom: 1px solid var(--surface-container); display: flex; align-items: flex-start; gap: var(--space-3);">
                                <div style="
                                    width: 36px; height: 36px; border-radius: var(--radius-md);
                                    background: {{ $activity->type === 'device' ? 'var(--primary-fixed)' : 'var(--surface-container)' }};
                                    color: {{ $activity->type === 'device' ? 'var(--primary)' : 'var(--on-surface-variant)' }};
                                    display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i data-lucide="{{ $activity->type === 'device' ? 'cpu' : 'activity' }}" style="width: 18px; height: 18px;"></i>
                                </div>
                                <div style="flex: 1; min-width: 0;">
                                    <div class="d-flex justify-content-between align-items-center" style="gap: 8px; margin-bottom: 4px;">
                                        <span class="body-md" style="font-weight: 600;">{{ $activity->title ?? 'Tanpa judul' }}</span>
                                        <span class="label-sm" style="background: {{ $activity->type === 'device' ? 'var(--primary-fixed)' : 'var(--surface-container)' }}; color: {{ $activity->type === 'device' ? 'var(--primary)' : 'var(--on-surface-variant)' }}; padding: 4px 8px; border-radius: var(--radius-sm);">
                                            {{ ucfirst($activity->type) }}
                                        </span>
                                    </div>
                                    <p class="body-sm" style="margin-bottom: 4px;">{{ $activity->description }}</p>
                                    <span class="label-sm" style="color: var(--outline);">{{ $activity->created_at }}</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div style="padding: var(--space-4); text-align: center;">
                        <p class="body-md" style="color: var(--on-surface-variant);">Belum ada aktivitas terbaru</p>
                    </div>
                @endif
            </article>
        </section>
    </div>

@endsection

@push('scripts')
    <script>
        /* =========================================
           CHART.JS SETUP
           ========================================= */
        let sensorChart;
        const maxDataPoints = 15; // Jumlah data yang ditampilkan di chart

        function initChart() {
            const ctx = document.getElementById('sensorChart').getContext('2d');
            
            Chart.defaults.font.family = "'Inter', sans-serif";
            Chart.defaults.color = "#6B7280";

            sensorChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: [], // Time labels
                    datasets: [
                        {
                            label: 'Suhu (°C)',
                            data: [],
                            borderColor: '#2F6B4F',
                            backgroundColor: 'rgba(47, 107, 79, 0.1)',
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#2F6B4F',
                            pointRadius: 3,
                            pointHoverRadius: 5
                        },
                        {
                            label: 'Kelembapan (%)',
                            data: [],
                            borderColor: '#3B82F6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#3B82F6',
                            pointRadius: 3,
                            pointHoverRadius: 5
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 8
                            }
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: '#1F2937',
                            titleColor: '#FFFFFF',
                            bodyColor: '#E5E7EB',
                            borderColor: '#374151',
                            borderWidth: 1
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                maxTicksLimit: 8
                            }
                        },
                        y: {
                            grid: {
                                color: '#F3F4F6',
                                drawBorder: false
                            },
                            beginAtZero: true,
                            suggestedMax: 100
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    }
                }
            });
        }

        function updateChart(temp, hum) {
            if(!sensorChart) return;

            const now = new Date();
            const timeLabel = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0') + ':' + now.getSeconds().toString().padStart(2, '0');

            // Add new labels
            sensorChart.data.labels.push(timeLabel);
            
            // Add new data
            sensorChart.data.datasets[0].data.push(temp !== null ? parseFloat(temp) : null);
            sensorChart.data.datasets[1].data.push(hum !== null ? parseFloat(hum) : null);

            // Shift if exceeding maxDataPoints
            if (sensorChart.data.labels.length > maxDataPoints) {
                sensorChart.data.labels.shift();
                sensorChart.data.datasets[0].data.shift();
                sensorChart.data.datasets[1].data.shift();
            }

            sensorChart.update('none'); // Use 'none' for smooth updates without full animation reset
        }

        /* =========================================
           LCD & SERVO EVENT HANDLERS
           ========================================= */
        document.addEventListener('DOMContentLoaded', function() {
            
            initChart();

            // SERVO SLIDER
            const servoAngleSlider = document.getElementById('servo-angle-slider');
            const servoAngleValue = document.getElementById('servo-angle-value');

            if (servoAngleSlider && servoAngleValue) {
                let debounceTimer = null;
                let lastSentAngle = null;

                const sendAngle = async (angle) => {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                    if (!csrfToken) return;

                    if (lastSentAngle === angle) return;
                    lastSentAngle = angle;

                    try {
                        const res = await fetch('/servo/send', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({ angle })
                        });
                        const result = await res.json().catch(() => ({}));
                        if (!res.ok) console.error(result.message);
                    } catch(e) {
                        console.error('Servo error:', e);
                    }
                };

                servoAngleSlider.addEventListener('input', (e) => {
                    const angle = Number(e.target.value);
                    servoAngleValue.innerText = `${angle}`;

                    if (debounceTimer) clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(() => {
                        sendAngle(angle);
                    }, 300);
                });
            }

            // LCD FORM
            const lcdForm = document.getElementById('lcd-form');
            const lcdInput = document.getElementById('lcd-input');

            if (lcdForm && lcdInput) {
                lcdForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const message = lcdInput.value.trim();
                    if (!message) return;

                    const submitBtn = lcdForm.querySelector('button[type="submit"]');
                    const originalHtml = submitBtn.innerHTML;
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i data-lucide="loader-2" class="animate-spin" style="width:16px;height:16px;display:inline-block;"></i> Mengirim...';
                    if (window.lucide) lucide.createIcons();

                    try {
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                        if (!csrfToken) throw new Error('CSRF token not found');

                        const response = await fetch('/lcd/send', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({ message })
                        });

                        const result = await response.json();
                        if (response.ok) {
                            lcdInput.value = '';
                            alert('Pesan terkirim ke LCD!');
                        } else {
                            alert(result.message || 'Gagal mengirim pesan.');
                        }
                    } catch (error) {
                        console.error('LCD Error:', error);
                        alert('Error koneksi ke server.');
                    } finally {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalHtml;
                        if (window.lucide) lucide.createIcons();
                    }
                });
            }
        });

        /* =========================================
           FETCH REALTIME DATA
           ========================================= */
        async function fetchRealtimeData() {
            try {
                const response = await fetch('/dashboard/realtime');
                const data = await response.json();

                /* TEMPERATURE */
                const temperature = data.temperature;
                const tempValueEl = document.getElementById('temperature-value');
                const tempStatusEl = document.getElementById('temperature-status');

                let currentTemp = null;
                if (temperature) {
                    currentTemp = temperature.data;
                    tempValueEl.innerText = temperature.data;
                    tempStatusEl.innerHTML = `<span class="status-dot"></span> ONLINE`;
                    tempStatusEl.classList.replace('status-offline', 'status-online');
                } else {
                    tempValueEl.innerText = '-';
                    tempStatusEl.innerHTML = `<span class="status-dot"></span> OFFLINE`;
                    tempStatusEl.classList.replace('status-online', 'status-offline');
                }

                /* HUMIDITY */
                const humidity = data.humidity;
                const humValueEl = document.getElementById('humidity-value');
                const humStatusEl = document.getElementById('humidity-status');

                let currentHum = null;
                if (humidity) {
                    currentHum = humidity.data;
                    humValueEl.innerText = humidity.data;
                    humStatusEl.innerHTML = `<span class="status-dot"></span> ONLINE`;
                    humStatusEl.classList.replace('status-offline', 'status-online');
                } else {
                    humValueEl.innerText = '-';
                    humStatusEl.innerHTML = `<span class="status-dot"></span> OFFLINE`;
                    humStatusEl.classList.replace('status-online', 'status-offline');
                }

                // Update Chart Data
                updateChart(currentTemp, currentHum);

                /* MQTT STATUS */
                const mqttStatus = document.getElementById('mqtt-status');
                const footerStatus = document.getElementById('footer-status');
                const hasOnlineDevice = data.devices.some(device => device.status === 'online');

                if (hasOnlineDevice) {
                    mqttStatus.innerHTML = `<span class="status-dot"></span> CONNECTED`;
                    footerStatus.innerHTML = `<span class="status-dot"></span> MQTT CONNECTED`;
                    mqttStatus.classList.replace('status-offline', 'status-online');
                    footerStatus.classList.replace('status-offline', 'status-online');
                } else {
                    mqttStatus.innerHTML = `<span class="status-dot"></span> DISCONNECTED`;
                    footerStatus.innerHTML = `<span class="status-dot"></span> MQTT DISCONNECTED`;
                    mqttStatus.classList.replace('status-online', 'status-offline');
                    footerStatus.classList.replace('status-online', 'status-offline');
                }

                /* DEVICE TABLE */
                const tableBody = document.getElementById('device-table-body');
                if (!data.devices || data.devices.length === 0) {
                    tableBody.innerHTML = `<tr><td class="table-cell" colspan="4" style="text-align: center;">Belum ada device yang terhubung</td></tr>`;
                } else {
                    tableBody.innerHTML = '';
                    data.devices.forEach(device => {
                        const statusClass = device.status === 'online' ? 'status-online' : 'status-offline';
                        tableBody.innerHTML += `
                            <tr>
                                <td class="table-cell"><span class="label-md">${device.serial_number}</span></td>
                                <td class="table-cell">
                                    <div class="iot-status ${statusClass}">
                                        <span class="status-dot"></span>
                                        ${device.status.toUpperCase()}
                                    </div>
                                </td>
                                <td class="table-cell">${device.topic ?? '-'}</td>
                                <td class="table-cell" style="color: var(--on-surface-variant); font-size: 14px;">${device.updated_at ?? '-'}</td>
                            </tr>
                        `;
                    });
                }
            } catch (error) {
                console.error('Fetch Error:', error);
            }
        }

        // Start Fetching
        fetchRealtimeData();
        setInterval(fetchRealtimeData, 1500); // 1.5s interval
    </script>
@endpush