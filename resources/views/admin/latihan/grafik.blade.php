@extends('layouts.app')

@section('title', 'Grafik Progres Lagu')
@section('page_title', 'Timeline Penguasaan Lagu')

@section('content')
<div class="row">
    <div class="col-12">
        {{-- FILTER & NAVIGASI --}}
        <div class="card shadow-sm mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="text-primary mb-0">Grafik Song Mastery</h5>
                    <small class="text-muted">Periode: {{ $periode->nama_periode }}</small>
                </div>
                <div class="d-flex gap-3">
                    {{-- Filter Materi --}}
                    <select class="form-control" id="materiFilter" onchange="filterGrafik()">
                        <option value="">Semua Materi</option>
                        @foreach($allMateris as $materi)
                            <option value="{{ $materi->id_materi }}">{{ $materi->judul_lagu }}</option>
                        @endforeach
                    </select>
                    {{-- Navigasi Periode --}}
                    <select class="form-control" onchange="location = this.value;">
                        @foreach($allPeriodes as $p)
                            <option value="{{ route('admin.latihan.grafik_periode', $p->id_periode) }}" {{ $p->id_periode == $periode->id_periode ? 'selected' : '' }}>
                                {{ $p->nama_periode }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-line mr-2"></i>Persentase Kelengkapan Lagu (%)
                </h6>
            </div>

            <div class="card-body">
                @if(count($grafikData) > 0)
                    <div id="noDataMessage" class="text-center py-5 text-muted" style="display: none;">
                        <i class="fas fa-chart-line fa-3x mb-3"></i>
                        <h5>Tidak Ada Data untuk Materi Ini</h5>
                        <p id="noDataText">Belum ada data target dan realisasi.</p>
                        <button class="btn btn-sm btn-primary" onclick="resetFilter()">Tampilkan Semua</button>
                    </div>
                    
                    <div id="chartContainer" style="position: relative; height:450px; width:100%">
                        <canvas id="sCurveChart"></canvas>
                    </div>
                
                    <div class="mt-3 text-center">
                        <small class="text-muted">Kategori:</small><br>
                        <span class="badge badge-primary">Intonasi</span>
                        <span class="badge badge-info">Diksi</span>
                        <span class="badge badge-warning">Ritmik</span>
                        <span class="badge badge-success">Dinamika</span>
                        <span class="badge badge-secondary">Makna Lagu</span>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-chart-line fa-3x mb-3"></i>
                        <h5>Belum Ada Data</h5>
                        <p>Belum ada input target/realisasi di periode ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const grafikData = @json($grafikData);
let chartInstance = null;

function createChart(filteredData = null) {
    const dataToUse = filteredData || grafikData;
    
    if (chartInstance) {
        chartInstance.destroy();
    }

    const ctx = document.getElementById('sCurveChart').getContext('2d');
    
    //Ambil semua tanggal unik dan urutkan (Kiri ke Kanan)
    const allDates = [...new Set(dataToUse.flatMap(item => item.labels))];
    const sortedDates = allDates.sort((a, b) => new Date(a) - new Date(b));
    
    // Format label tanggal (Sumbu X)
    const formattedLabels = sortedDates.map(date => {
        const d = new Date(date);
        return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
    });
    
    const datasets = [];
    
    dataToUse.forEach(item => {
        function addOpacity(hex, opacity) {
            const r = parseInt(hex.slice(1, 3), 16);
            const g = parseInt(hex.slice(3, 5), 16);
            const b = parseInt(hex.slice(5, 7), 16);
            return `rgba(${r}, ${g}, ${b}, ${opacity})`;
        }
        
        // Align data agar sesuai dengan urutan tanggal
        const alignedPlanned = [];
        const alignedActual = [];
        const alignedPlannedMetadata = []; // Untuk simpan info 'Sampai Bar X' (target)
        const alignedActualMetadata = []; // Untuk simpan info 'Sampai Bar X' (realisasi)
        
        sortedDates.forEach(date => {
            const index = item.labels.indexOf(date);
            
            if (index !== -1) {
                alignedPlanned.push(item.planned[index]);
                alignedActual.push(item.actual[index]);
                alignedPlannedMetadata.push(item.plannedBirama[index]);
                alignedActualMetadata.push(item.actualBirama[index]);
            } else {
                alignedPlanned.push(null); // Putus garis jika tidak ada data hari itu
                alignedActual.push(null);
                alignedPlannedMetadata.push(null);
                alignedActualMetadata.push(null);
            }
        });
        
        // Planned line (dashed) - TARGET
        datasets.push({
            label: `${item.materi} - ${item.kategori} (Target)`,
            data: alignedPlanned,
            borderColor: item.color,
            backgroundColor: addOpacity(item.color, 0.1),
            borderWidth: 2,
            borderDash: [5, 5], // Garis putus
            tension: 0.1,
            pointRadius: 4,
            pointHoverRadius: 6,
            fill: false,
            metaBars: alignedPlannedMetadata,
            totalBars: item.total_bars_lagu
        });
        
        // Actual line (solid) - REALISASI
        datasets.push({
            label: `${item.materi} - ${item.kategori} (Realisasi)`,
            data: alignedActual,
            borderColor: item.color,
            backgroundColor: addOpacity(item.color, 0.2),
            borderWidth: 3,
            tension: 0.1,
            pointRadius: 4,
            pointHoverRadius: 6,
            fill: false,
            metaBars: alignedActualMetadata,
            totalBars: item.total_bars_lagu
        });
    });

    chartInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels: formattedLabels, // Sumbu X = Tanggal
            datasets: datasets
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'nearest',
                axis: 'x',
                intersect: false
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const pct = context.parsed.y; // Nilai % ada di Y
                            const dataset = context.dataset;
                            const index = context.dataIndex;
                            const barVal = dataset.metaBars[index];
                            const total = dataset.totalBars;
                            
                            if (pct !== null) {
                                return `${dataset.label}: ${pct}% (Bar ${barVal} / ${total})`;
                            }
                            return null;
                        }
                    }
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Tanggal Latihan'
                    }
                },
                y: {
                    min: 0,
                    max: 100, // Kunci maksimal 100%
                    title: {
                        display: true,
                        text: 'Persentase Penguasaan (%)'
                    },
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            }
        }
    });
}

function filterGrafik() {
    const selectedMateri = document.getElementById('materiFilter').value;
    
    if (!selectedMateri) {
        document.getElementById('chartContainer').style.display = 'block';
        document.getElementById('noDataMessage').style.display = 'none';
        createChart();
        return;
    }
    
    // Cari text nama materi
    const selectedOption = document.querySelector(`#materiFilter option[value="${selectedMateri}"]`);
    const selectedMateriName = selectedOption ? selectedOption.textContent.trim() : '';
    
    // Filter array
    const filteredData = grafikData.filter(item => {
        const itemMateri = item.materi ? item.materi.trim() : '';
        return itemMateri === selectedMateriName;
    });
    
    if (filteredData.length === 0) {
        document.getElementById('chartContainer').style.display = 'none';
        document.getElementById('noDataMessage').style.display = 'block';
        document.getElementById('noDataText').textContent = `Belum ada data progres untuk materi "${selectedMateriName}".`;
        return;
    }
    
    document.getElementById('chartContainer').style.display = 'block';
    document.getElementById('noDataMessage').style.display = 'none';
    createChart(filteredData);
}

function resetFilter() {
    document.getElementById('materiFilter').value = '';
    filterGrafik();
}

document.addEventListener('DOMContentLoaded', function() {
    createChart();
});
</script>
@endpush
@endsection