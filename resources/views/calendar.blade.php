@extends('layout.master')

@section('content')
<style>
    .calendar-card {
        border-radius: 16px;
        background: linear-gradient(135deg, #fdf2f8 0%, #eff6ff 100%);
        border: 1px solid #fbcfe8 !important;
    }
    .fc-theme-standard .fc-scrollgrid { border: none; }
    .fc-theme-standard td, .fc-theme-standard th { border: none; padding: 4px; }
    
    /* Header nama hari (Sun, Mon, dst) */
    .fc-col-header-cell-cushion {
        color: #2563eb;
        font-weight: 700;
        text-decoration: none;
        padding: 8px 0;
    }

    /* Kotak tanggal */
    .fc-daygrid-day-frame {
        background-color: #ffffff;
        border: 1px solid #dbeafe;
        border-radius: 10px;
        min-height: 100px;
        transition: all 0.2s ease;
    }
    .fc-daygrid-day-frame:hover {
        border-color: #f472b6;
        box-shadow: 0 4px 10px rgba(236, 72, 153, 0.12);
    }

    /* Angka tanggal */
    .fc-daygrid-day-number {
        color: #1e3a8a;
        font-weight: 600;
        text-decoration: none;
        padding: 8px !important;
    }

    /* Highlight khusus tanggal hari ini (Pink) */
    .fc-day-today {
        background-color: transparent !important;
    }
    .fc-day-today .fc-daygrid-day-frame { 
        background-color: #fdf2f8 !important; 
        border: 2px solid #ec4899 !important; 
    }
    .fc-day-today .fc-daygrid-day-number {
        color: #db2777;
        font-weight: 800;
    }
    
    /* Tombol navigasi kalender (Biru & Pink) */
    .fc .fc-button-primary { 
        background-color: #3b82f6; 
        color: #ffffff; 
        border: none; 
        border-radius: 50px; 
        padding: 6px 16px;
        font-weight: 500;
        text-transform: capitalize;
        transition: all 0.2s ease;
    }
    .fc .fc-button-primary:hover { 
        background-color: #ec4899; 
        color: #ffffff; 
    }
    .fc .fc-button-primary:not(:disabled).fc-button-active,
    .fc .fc-button-primary:not(:disabled):active { 
        background-color: #db2777; 
        color: #ffffff; 
    }
    .fc .fc-button-primary:disabled {
        background-color: #93c5fd;
        opacity: 0.7;
    }

    /* Judul Bulan & Tahun */
    .fc-toolbar-title { 
        font-weight: 800; 
        color: #1e40af; 
    }
</style>

<div class="container-fluid px-4 py-3">
    <!-- Hapus class text-white jika background Anda terang -->
    <h4 class="mb-4 fw-bold text-white">Calendar</h4>

    <div class="card shadow-sm calendar-card border-0">
        <div class="card-body p-4">
            <!-- Kalender akan di-generate secara otomatis di dalam div ini -->
            <div id="calendar"></div>
        </div>
    </div>
</div>

<!-- Load FullCalendar.js langsung dari CDN -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    
    var calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      headerToolbar: {
        left: 'title',
        right: 'today prev,next'
      },
      buttonText: {
        today: 'Hari Ini' // Mengubah teks tombol kembali ke hari ini
      },
      height: 'auto', // Menyesuaikan tinggi secara otomatis
    });
    
    calendar.render();
  });
</script>
@endsection

@section('js')

@endsection