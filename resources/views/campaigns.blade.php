@extends('layout.master')

@section('content')
<style>
  .campaign-tabs {
    background-color: #f1f5f9;
    padding: 4px;
    border-radius: 10px;
    display: inline-flex;
    gap: 4px;
  }
  .campaign-tabs .nav-link {
    color: #64748b;
    font-weight: 500;
    font-size: 0.9rem;
    padding: 6px 18px;
    border-radius: 8px;
    border: none;
    background: transparent;
  }
  .campaign-tabs .nav-link.active {
    background-color: #ffffff;
    color: #0f172a;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
  }
  .campaign-card {
    background-color: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 20px;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    cursor: pointer;
  }
  .campaign-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
    border-color: #93c5fd;
  }
  .campaign-title {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
  }
  .campaign-meta {
    font-size: 0.85rem;
    color: #64748b;
  }
</style>

<main class="app-main">
  <div class="container-fluid px-4 py-4">

    <!-- Notifikasi jika berhasil buat campaign -->
    @if (session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif

    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div>
        <h4 class="fw-bold mb-1">Campaigns</h4>
        <p class="text-muted small mb-0">Kelola campaign affiliate dan pantau performa kreator.</p>
      </div>
      <button type="button" class="btn btn-primary rounded-3 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#createCampaignModal">
        <i class="bi bi-plus-lg me-1"></i> Create Campaign
      </button>
    </div>

    <!-- Toolbar: Tabs & Search -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <ul class="nav campaign-tabs" id="campaignTab" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active" id="active-tab" data-bs-toggle="tab" data-bs-target="#active-pane" type="button" role="tab">
            Active
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link" id="expired-tab" data-bs-toggle="tab" data-bs-target="#expired-pane" type="button" role="tab">
            Expired
          </button>
        </li>
      </ul>

      <div class="input-group" style="max-width: 260px;">
        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
        <input type="text" class="form-control border-start-0 ps-0" placeholder="Cari campaign..." />
      </div>
    </div>

    <!-- Tab Content -->
    <div class="tab-content" id="campaignTabContent">
      
      <!-- Tab Active Campaigns -->
      <div class="tab-pane fade show active" id="active-pane" role="tabpanel">
        <div class="row g-4">
          @forelse ($activeCampaigns as $campaign)
            <div class="col-12 col-sm-6 col-lg-3">
              <div class="campaign-card h-100 d-flex flex-column justify-content-between">
                <div>
                  <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <div class="campaign-title">{{ $campaign->name }}</div>
                    <span class="badge bg-primary-subtle text-primary rounded-pill">Active</span>
                  </div>
                  <hr class="my-3 opacity-25" />
                  <div class="d-flex align-items-center gap-2 mb-2 text-muted small">
                    <i class="bi bi-wallet2 text-primary fs-6"></i>
                    <span><strong class="text-dark">Rp {{ number_format($campaign->budget, 0, ',', '.') }}</strong> spent</span>
                  </div>
                </div>
                <div class="campaign-meta pt-2 d-flex gap-3">
                  <span><i class="bi bi-people me-1"></i>{{ $campaign->creators_count }} creators</span>
                  <span><i class="bi bi-camera-video me-1"></i>{{ $campaign->posts_count }} posts</span>
                </div>
              </div>
            </div>
          @empty
            <div class="col-12">
              <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body text-center text-muted py-5">
                  Belum ada campaign aktif. Klik <strong>Create Campaign</strong> untuk membuat baru.
                </div>
              </div>
            </div>
          @endforelse
        </div>
      </div>

      <!-- Tab Expired Campaigns -->
      <div class="tab-pane fade" id="expired-pane" role="tabpanel">
        <div class="row g-4">
          @forelse ($expiredCampaigns as $campaign)
            <div class="col-12 col-sm-6 col-lg-3">
              <div class="campaign-card h-100 d-flex flex-column justify-content-between">
                <div>
                  <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <div class="campaign-title">{{ $campaign->name }}</div>
                    <span class="badge bg-secondary-subtle text-secondary rounded-pill">Expired</span>
                  </div>
                  <hr class="my-3 opacity-25" />
                  <div class="d-flex align-items-center gap-2 mb-2 text-muted small">
                    <i class="bi bi-wallet2 text-secondary fs-6"></i>
                    <span><strong class="text-dark">Rp {{ number_format($campaign->budget, 0, ',', '.') }}</strong> spent</span>
                  </div>
                </div>
                <div class="campaign-meta pt-2 d-flex gap-3">
                  <span><i class="bi bi-people me-1"></i>{{ $campaign->creators_count }} creators</span>
                  <span><i class="bi bi-camera-video me-1"></i>{{ $campaign->posts_count }} posts</span>
                </div>
              </div>
            </div>
          @empty
            <div class="col-12">
              <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body text-center text-muted py-5">
                  <i class="bi bi-archive fs-2 d-block mb-2"></i>
                  Belum ada campaign yang expired.
                </div>
              </div>
            </div>
          @endforelse
        </div>
      </div>

    </div>
  </div>
</main>

<!-- Modal Create Campaign -->
<div class="modal fade" id="createCampaignModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title fw-bold">Create New Campaign</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="/campaigns" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label for="campaign_name" class="form-label">Nama Campaign</label>
            <input type="text" class="form-control" id="campaign_name" name="name" placeholder="Contoh: Payday Sale Desember" required />
          </div>
          <div class="mb-3">
            <label for="campaign_budget" class="form-label">Budget (Rp)</label>
            <input type="number" class="form-control" id="campaign_budget" name="budget" placeholder="0" value="0" />
          </div>
          <div class="mb-3">
            <label for="campaign_status" class="form-label">Status</label>
            <select class="form-select" id="campaign_status" name="status">
              <option value="active">Active</option>
              <option value="expired">Expired</option>
            </select>
          </div>
        </div>
        <div class="modal-footer border-top-0 pt-0">
          <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary rounded-3 px-4">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('js')

@endsection