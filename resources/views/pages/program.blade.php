@extends('layouts.main')

@section('title', 'Program Kegiatan Harian Santri')

@section('content')

<section class="program-harian-section py-5 bg-light position-relative">
  <div class="container text-center">

    <!-- Header Section -->
    <div class="text-center mb-5 pb-3">
        <h2 class="fw-bold text-primary display-5" style="letter-spacing: -1px;">Program Kegiatan Harian Santri</h2>
        <p class="text-muted mx-auto" style="max-width: 600px; font-size: 1.1rem;">
          {{ isset($programImage) && $programImage->title ? $programImage->title : 'Jadwal kegiatan santri Pondok Pesantren Darul Ulum yang mendidik kedisiplinan, akhlak, dan ilmu setiap hari.' }}
        </p>
        <div class="mx-auto mt-3" style="width: 70px; height: 4px; background: linear-gradient(90deg, #0d6efd 0%, #6610f2 100%); border-radius: 2px;"></div>
    </div>

    <!-- Foto / Banner di Tengah -->
    <div class="mb-5 d-flex justify-content-center">
      <div class="rounded-4 overflow-hidden shadow-sm bg-white p-3 border" style="max-width: 680px; border-radius: 20px;">
        <img src="{{ isset($programImage) && $programImage->image ? asset('storage/' . $programImage->image) : asset('assets/img/logo_pesantren.png') }}"
             alt="{{ isset($programImage) && $programImage->title ? $programImage->title : 'Logo Pesantren Darul Ulum' }}"
             class="img-fluid rounded-3 program-image" style="max-height: 280px; object-fit: contain;">
      </div>
    </div>

    <!-- Tabel Jadwal Modern -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5 mx-auto" style="max-width: 960px; border-radius: 16px;">
      <div class="table-responsive">
        <table class="table align-middle mb-0 modern-program-table">
          <thead>
            <tr>
              <th scope="col" style="width: 180px;">Waktu</th>
              <th scope="col" style="width: 280px;">Kegiatan</th>
              <th scope="col">Keterangan</th>
            </tr>
          </thead>
          <tbody>
            @if(isset($programItems) && $programItems->count() > 0)
              @foreach($programItems as $item)
                <tr>
                  <td class="fw-bold text-primary time-column">
                    <i class="far fa-clock me-2 text-primary-50"></i>{{ $item->title }}
                  </td>
                  <td class="fw-semibold text-dark activity-column">
                    {{ $item->subtitle }}
                  </td>
                  <td class="text-muted desc-column">
                    {{ $item->content }}
                  </td>
                </tr>
              @endforeach
            @else
              <tr>
                <td colspan="3" class="text-center text-muted py-5 bg-white">
                  <i class="fas fa-calendar-times fa-2x mb-3 text-black-50 d-block"></i>
                  <span>Belum ada data program harian saat ini. Silakan tambahkan melalui Admin Panel.</span>
                </td>
              </tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>

  </div>
</section>

<!-- Custom Styling for Modern Schedule Table -->
<style>
  .modern-program-table {
    border-collapse: separate;
    margin: 0;
  }
  
  .modern-program-table thead th {
    background: linear-gradient(90deg, #002244 0%, #003366 100%) !important;
    color: #ffffff !important;
    font-weight: 700;
    font-size: 0.95rem;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    padding: 18px 24px;
    border: none;
  }
  
  .modern-program-table tbody tr {
    transition: all 0.25s ease;
    border-bottom: 1px solid #eef2f5;
  }
  
  .modern-program-table tbody tr:last-child {
    border-bottom: none;
  }
  
  .modern-program-table tbody tr:hover {
    background-color: rgba(13, 110, 253, 0.03) !important;
    transform: scale(1.002);
  }
  
  .modern-program-table tbody td {
    padding: 16px 24px;
    border: none;
  }
  
  .time-column {
    font-size: 1.05rem;
    letter-spacing: -0.2px;
  }
  
  .activity-column {
    font-size: 1.05rem;
  }
  
  .desc-column {
    font-size: 0.95rem;
    line-height: 1.5;
    text-align: left;
  }
  
  @media (max-width: 768px) {
    .modern-program-table tbody td {
      padding: 14px 16px;
    }
    .modern-program-table thead th {
      padding: 14px 16px;
    }
  }
</style>

@endsection
