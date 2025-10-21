@extends('dashboard.layouts.main')

@section('container')
<!-- Header Section -->
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4">
    <div class="d-flex align-items-center">
        <div class="bg-danger bg-gradient rounded-circle p-2 me-3">
            <i class="bi bi-exclamation-triangle text-white"></i>
        </div>
        <div>
            <h1 class="h2 mb-0 text-danger fw-bold">Laporan Insiden Keamanan Siber</h1>
            <p class="text-muted mb-0">Daftar laporan insiden yang telah dibuat</p>
        </div>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="/dashboard" class="text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Laporan Insiden</li>
        </ol>
    </nav>
</div>

<!-- Action Buttons and Filters -->
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <a href="{{ route('incident-reports.create') }}" class="btn btn-danger">
                    <i class="bi bi-plus-circle me-2"></i>Buat Laporan Insiden
                </a>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#exportFilters">
                    <i class="bi bi-funnel me-2"></i>Filter & Export PDF
                </button>
                <div class="input-group" style="width: 300px;">
                    <input type="text" class="form-control" placeholder="Cari laporan..." id="searchInput">
                    <button class="btn btn-outline-secondary" type="button">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Export Filters Panel -->
        <div class="collapse" id="exportFilters">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="bi bi-file-earmark-pdf me-2"></i>Export Rekap PDF</h6>
                </div>
                <div class="card-body">
                    <form id="exportForm" action="{{ route('incident-reports.export-pdf') }}" method="GET" target="_blank">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="start_date" class="form-label">Tanggal Mulai</label>
                                <input type="date" class="form-control" id="start_date" name="start_date">
                            </div>
                            <div class="col-md-3">
                                <label for="end_date" class="form-label">Tanggal Akhir</label>
                                <input type="date" class="form-control" id="end_date" name="end_date">
                            </div>
                            <div class="col-md-2">
                                <label for="severity" class="form-label">Tingkat Keparahan</label>
                                <select class="form-select" id="severity" name="severity">
                                    <option value="">Semua</option>
                                    <option value="low">Rendah</option>
                                    <option value="medium">Sedang</option>
                                    <option value="high">Tinggi</option>
                                    <option value="critical">Kritis</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="">Semua</option>
                                    <option value="open">Terbuka</option>
                                    <option value="investigating">Investigasi</option>
                                    <option value="resolved">Terselesaikan</option>
                                    <option value="closed">Ditutup</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="organization" class="form-label">Organisasi</label>
                                <select class="form-select" id="organization" name="organization">
                                    <option value="">Semua</option>
                                    <option value="Diskominfo">Diskominfo</option>
                                    <option value="Sekretariat Daerah">Sekretariat Daerah</option>
                                    <option value="Dinas Pendidikan">Dinas Pendidikan</option>
                                    <option value="Dinas Kesehatan">Dinas Kesehatan</option>
                                    <option value="Dinas Sosial">Dinas Sosial</option>
                                    <option value="RSUD">RSUD Purwakarta</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-secondary" onclick="clearFilters()">
                                        <i class="bi bi-arrow-clockwise me-2"></i>Reset Filter
                                    </button>
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-file-earmark-pdf me-2"></i>Download Rekap PDF
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reports Table -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        @if($reports->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>No. Laporan</th>
                            <th>Judul Insiden</th>
                            <th>Organisasi</th>
                            <th>Jenis Insiden</th>
                            <th>Tingkat Keparahan</th>
                            <th>Urgensi</th>
                            <th>Status</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reports as $report)
                        <tr>
                            <td>
                                <span class="fw-bold">{{ $report->report_number }}</span>
                            </td>
                            <td>
                                <div>
                                    <span class="fw-semibold">{{ Str::limit($report->incident_title, 40) }}</span>
                                    <br>
                                    <small class="text-muted">{{ $report->reporter_name }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $report->organization }}</span>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $report->incident_type_display }}</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $report->severity_color }}">
                                    {{ $report->severity_level_display }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $report->urgency_color }}">
                                    {{ $report->urgency_level_display }}
                                </span>
                            </td>
                            <td>
                                @switch($report->status)
                                    @case('open')
                                        <span class="badge bg-warning">Baru</span>
                                        @break
                                    @case('in_progress')
                                        <span class="badge bg-info">Proses</span>
                                        @break
                                    @case('resolved')
                                        <span class="badge bg-success">Selesai</span>
                                        @break
                                    @case('closed')
                                        <span class="badge bg-secondary">Ditutup</span>
                                        @break
                                    @default
                                        <span class="badge bg-light text-dark">{{ ucfirst($report->status) }}</span>
                                @endswitch
                            </td>
                            <td>
                                <small>{{ $report->created_at->format('d/m/Y H:i') }}</small>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('incident-reports.show', $report) }}">
                                                <i class="bi bi-eye me-2"></i>Lihat Detail
                                            </a>
                                        </li>
                                        @if(auth()->user()->isAdmin())
                                        <li>
                                            <a class="dropdown-item" href="{{ route('incident-reports.edit', $report) }}">
                                                <i class="bi bi-pencil me-2"></i>Edit Status
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('incident-reports.destroy', $report) }}" method="POST" 
                                                  onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="bi bi-trash me-2"></i>Hapus
                                                </button>
                                            </form>
                                        </li>
                                        @endif
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-inbox display-1 text-muted"></i>
                </div>
                <h5 class="text-muted">Belum ada laporan insiden</h5>
                <p class="text-muted mb-3">Mulai dengan membuat laporan insiden pertama</p>
                <a href="{{ route('incident-reports.create') }}" class="btn btn-danger">
                    <i class="bi bi-plus-circle me-1"></i>
                    Buat Laporan Pertama
                </a>
            </div>
        @endif
    </div>
    
    @if($reports->hasPages())
    <div class="card-footer bg-white">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Menampilkan {{ $reports->firstItem() }} - {{ $reports->lastItem() }} 
                dari {{ $reports->total() }} laporan
            </div>
            <div>
                {{ $reports->links() }}
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Statistics Cards -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Total Laporan</h6>
                        <h3>{{ \App\Models\IncidentReport::count() }}</h3>
                    </div>
                    <div>
                        <i class="bi bi-file-earmark-text display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Menunggu</h6>
                        <h3>{{ \App\Models\IncidentReport::where('status', 'open')->count() }}</h3>
                    </div>
                    <div>
                        <i class="bi bi-clock display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Diproses</h6>
                        <h3>{{ \App\Models\IncidentReport::where('status', 'in_progress')->count() }}</h3>
                    </div>
                    <div>
                        <i class="bi bi-gear display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Selesai</h6>
                        <h3>{{ \App\Models\IncidentReport::where('status', 'resolved')->count() }}</h3>
                    </div>
                    <div>
                        <i class="bi bi-check-circle display-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Simple search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('tbody tr');
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
    
    // Set default date range for export (last 30 days)
    const today = new Date();
    const lastMonth = new Date(today.getTime() - (30 * 24 * 60 * 60 * 1000));
    
    document.getElementById('end_date').value = today.toISOString().split('T')[0];
    document.getElementById('start_date').value = lastMonth.toISOString().split('T')[0];
});

// Clear all filters function
function clearFilters() {
    document.getElementById('start_date').value = '';
    document.getElementById('end_date').value = '';
    document.getElementById('severity').value = '';
    document.getElementById('status').value = '';
    document.getElementById('organization').value = '';
}

// Validate export form
document.getElementById('exportForm').addEventListener('submit', function(e) {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;
    
    if (startDate && endDate && new Date(startDate) > new Date(endDate)) {
        e.preventDefault();
        alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir!');
        return false;
    }
    
    // Show loading message
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Generating PDF...';
    submitBtn.disabled = true;
    
    // Re-enable button after 3 seconds
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 3000);
});
</script>
@endsection