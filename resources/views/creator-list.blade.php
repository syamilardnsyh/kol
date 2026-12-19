@extends('layout.master')

@section('content')
<style>
  .list-sidebar {
    background-color: #ffffff;
    border-right: 1px solid #e9ecef;
    min-height: calc(100vh - 120px);
  }
  .list-item-btn {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    padding: 10px 14px;
    border: none;
    background: transparent;
    border-radius: 8px;
    color: #495057;
    font-size: 0.9rem;
    transition: all 0.15s ease;
    text-align: left;
  }
  .list-item-btn:hover {
    background-color: #f8f9fa;
  }
  .list-item-btn.active {
    background-color: #e8f5e9;
    color: #198754;
    font-weight: 600;
  }
  .list-item-btn i {
    color: #f59e0b;
    margin-right: 10px;
    font-size: 1.05rem;
  }
  .platform-switcher {
    background-color: #f1f3f5;
    border-radius: 50px;
    padding: 3px;
    display: inline-flex;
    gap: 2px;
  }
  .platform-btn {
    border: none;
    background: transparent;
    border-radius: 50px;
    padding: 5px 14px;
    color: #6c757d;
    transition: all 0.15s ease;
  }
  .platform-btn.active {
    background-color: #ffffff;
    color: #111827;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  }
  .filter-pill {
    border: 1px solid #dee2e6;
    background-color: #ffffff;
    color: #495057;
    border-radius: 50px;
    padding: 5px 14px;
    font-size: 0.85rem;
  }
  .filter-pill.active {
    background-color: #eff6ff;
    border-color: #3b82f6;
    color: #1d4ed8;
  }
  .creator-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    object-fit: cover;
  }
  .star-btn {
    cursor: pointer;
    color: #adb5bd;
    font-size: 1.05rem;
  }
  .star-btn.active {
    color: #f59e0b;
  }
</style>

<main class="app-main bg-white">
  <!-- Header -->
  <div class="border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
    <h4 class="fw-bold mb-0">Manage Creator List</h4>
    <button class="btn btn-primary btn-sm rounded-3 px-3 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#addCreatorModal">
      <i class="bi bi-person-plus-fill me-1"></i> Add Creator
    </button>
  </div>

  <div class="container-fluid p-0">
    <div class="row g-0">
      
      <!-- Sidebar Kiri: MY LISTS (Tab Creator List) -->
      <div class="col-12 col-md-3 col-lg-2 list-sidebar p-3">
        <div class="input-group input-group-sm mb-3">
          <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
          <input type="text" id="searchListInput" class="form-control border-start-0 ps-0" placeholder="Search List" />
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2 px-1">
          <span class="text-uppercase text-muted fw-semibold" style="font-size: 0.72rem; letter-spacing: 0.5px;">My Lists</span>
          <button class="btn btn-sm btn-outline-primary py-0 px-2 rounded-pill" style="font-size: 0.75rem;" data-bs-toggle="modal" data-bs-target="#addListModal">
            <i class="bi bi-plus-lg"></i> New List
          </button>
        </div>

        <!-- Container Daftar Tab/List -->
        <div id="listsContainer" class="d-flex flex-column gap-1"></div>
      </div>

      <!-- Konten Kanan: Tabel Creator -->
      <div class="col-12 col-md-9 col-lg-10 p-4 bg-light bg-opacity-25">
        
        <!-- Toolbar Atas -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
          <div class="input-group" style="max-width: 340px;">
            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
            <input type="text" id="searchCreatorInput" class="form-control border-start-0 ps-0" placeholder="Search creator..." />
          </div>

          <div class="d-flex gap-2">
            <select id="sortCreatorSelect" class="form-select form-select-sm rounded-pill px-3" style="width: auto;">
              <option value="newest">Sort By: Added Time</option>
              <option value="followers">Sort By: Followers</option>
              <option value="engagement">Sort By: Engagement (%)</option>
            </select>
          </div>
        </div>

        <!-- Bar Filter Platform & Pill -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="platform-switcher">
              <button class="platform-btn active" data-platform="all" title="All Platforms"><i class="bi bi-grid"></i></button>
              <button class="platform-btn" data-platform="instagram" title="Instagram"><i class="bi bi-instagram"></i></button>
              <button class="platform-btn" data-platform="tiktok" title="TikTok"><i class="bi bi-tiktok"></i></button>
              <button class="platform-btn" data-platform="youtube" title="YouTube"><i class="bi bi-youtube"></i></button>
            </div>

            <button class="filter-pill" id="filterFavBtn"><i class="bi bi-star me-1"></i> Show favourites only</button>
            <button class="filter-pill" id="filterEmailBtn"><i class="bi bi-envelope me-1"></i> With email</button>
          </div>

          <div class="text-muted small" id="showingInfo">Showing 0 of 0</div>
        </div>

        <!-- Tabel Creator -->
        <div class="card border shadow-sm rounded-3 overflow-hidden">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 bg-white">
              <thead class="table-light text-muted" style="font-size: 0.78rem;">
                <tr>
                  <th>NAME</th>
                  <th class="text-end">FOLLOWERS</th>
                  <th class="text-end">ENGAGEMENT (%)</th>
                  <th>EMAIL</th>
                  <th>NOTES</th>
                  <th class="text-center" style="width: 70px;">AKSI</th>
                </tr>
              </thead>
              <tbody id="creatorTableBody" style="font-size: 0.9rem;"></tbody>
            </table>
          </div>
        </div>

      </div>
    </div>
  </div>
</main>

<!-- Modal Tambah Tab/List Baru -->
@php
  $storeListUrl = \Illuminate\Support\Facades\Route::has('lists.store')
    ? route('lists.store')
    : url('/mylist/lists');
@endphp

<!-- Modal Tambah Tab/List Baru -->
<div class="modal fade" id="addListModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header border-bottom-0 pb-0">
        <h6 class="modal-title fw-bold">Buat List Baru</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ $storeListUrl }}" method="POST">
        @csrf
        <div class="modal-body">
          <label class="form-label small">Nama List / Tab</label>
          <input type="text" name="name" class="form-control" placeholder="Contoh: KOL Beauty" required />
        </div>
        <div class="modal-footer border-top-0 pt-0">
          <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary btn-sm px-3">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Tambah Creator ke Dalam List -->
<div class="modal fade" id="addCreatorModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title fw-bold">Tambah Creator</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      @php
  $storeCreatorUrl = \Illuminate\Support\Facades\Route::has('creators.store')
    ? route('creators.store')
    : url('/mylist/creators');
@endphp

<form action="{{ $storeCreatorUrl }}" method="POST">
  @csrf
  <div class="modal-body">
    <div class="mb-3">
      <label class="form-label">Masukkan ke List</label>
      <select name="creator_list_id" id="creatorListSelect" class="form-select" required>
        @forelse ($lists as $list)
          <option value="{{ $list->id }}">{{ $list->name }}</option>
        @empty
          <option value="" disabled selected>Buat list terlebih dahulu</option>
        @endforelse
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Nama Creator</label>
      <input type="text" name="name" class="form-control" placeholder="Contoh: Fahri Sutedja" required />
    </div>
    <div class="row g-2 mb-3">
      <div class="col-4">
        <label class="form-label">Platform</label>
        <select name="platform" class="form-select">
          <option value="instagram">Instagram</option>
          <option value="tiktok">TikTok</option>
          <option value="youtube">YouTube</option>
        </select>
      </div>
      <div class="col-4">
        <label class="form-label">Followers</label>
        <input type="text" name="followers" class="form-control" placeholder="16.8K" required />
      </div>
      <div class="col-4">
        <label class="form-label">Engagement (%)</label>
        <input type="number" step="0.01" name="engagement" class="form-control" placeholder="1.25" value="0" />
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Email (Opsional)</label>
      <input type="email" name="email" class="form-control" placeholder="creator@email.com" />
    </div>
    <div class="mb-2">
      <label class="form-label">Notes (Opsional)</label>
      <input type="text" name="notes" class="form-control" placeholder="Catatan ratecard / niche..." />
    </div>
  </div>
  <div class="modal-footer border-top-0 pt-0">
    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
    <button type="submit" class="btn btn-primary px-4">Simpan</button>
  </div>
</form>
    </div>
  </div>
</div>

@php
  $destroyUrlTemplate = \Illuminate\Support\Facades\Route::has('lists.destroy')
    ? route('lists.destroy', '__ID__')
    : url('/mylist/lists/__ID__');

  $destroyCreatorUrlTemplate = \Illuminate\Support\Facades\Route::has('creators.destroy')
    ? route('creators.destroy', '__ID__')
    : url('/mylist/creators/__ID__');
@endphp

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const dbLists = @json($lists);
    const creators = @json($creators);
    const destroyUrlTemplate = @json($destroyUrlTemplate);
    const destroyCreatorUrlTemplate = @json($destroyCreatorUrlTemplate);

    const lists = [{ id: 'all', name: 'All Influencers' }, ...dbLists];

    let activeListId = 'all';
    let activePlatform = 'all';
    let onlyWithEmail = false;

    const listsContainer = document.getElementById('listsContainer');
    const creatorTableBody = document.getElementById('creatorTableBody');
    const showingInfo = document.getElementById('showingInfo');
    const searchListInput = document.getElementById('searchListInput');
    const searchCreatorInput = document.getElementById('searchCreatorInput');
    const filterEmailBtn = document.getElementById('filterEmailBtn');

    if (!listsContainer) return;

    function renderLists(keyword = '') {
      @if ($errors->any())
      <div class="alert alert-danger alert-dismissible fade show m-3 mb-0" role="alert">
      <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      @endif
      listsContainer.innerHTML = '';
      lists
        .filter(l => l.name.toLowerCase().includes(keyword.toLowerCase()))
        .forEach(list => {
          const count = list.id === 'all'
            ? creators.length
            : creators.filter(c => c.creator_list_id == list.id).length;

          const wrapper = document.createElement('div');
          wrapper.className = 'd-flex align-items-center gap-1';

          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = `list-item-btn flex-grow-1 gap-2 ${activeListId == list.id ? 'active' : ''}`;
          btn.style.minWidth = '0';
          btn.innerHTML = `
            <span class="text-truncate"><i class="bi bi-folder2"></i>${list.name}</span>
            <span class="text-muted small flex-shrink-0">${count}</span>
          `;
          btn.onclick = () => {
            activeListId = list.id;
            const selectEl = document.getElementById('creatorListSelect');
            if (selectEl && list.id !== 'all') {
              selectEl.value = list.id;
            }
            renderLists(searchListInput ? searchListInput.value : '');
            renderCreators();
          };
          wrapper.appendChild(btn);

          if (list.id !== 'all') {
            const delForm = document.createElement('form');
            delForm.method = 'POST';
            delForm.action = destroyUrlTemplate.replace('__ID__', list.id);
            delForm.className = 'm-0 flex-shrink-0';
            delForm.onsubmit = function (e) {
              if (!confirm(`Yakin ingin menghapus list "${list.name}" beserta semua creator di dalamnya?`)) {
                e.preventDefault();
              }
            };
            delForm.innerHTML = `
              <input type="hidden" name="_token" value="{{ csrf_token() }}">
              <input type="hidden" name="_method" value="DELETE">
              <button type="submit" class="btn btn-sm text-danger border-0 px-2" title="Hapus List">
                <i class="bi bi-trash"></i>
              </button>
            `;
            wrapper.appendChild(delForm);
          }

          listsContainer.appendChild(wrapper);
        });
    }

    function renderCreators() {
   if (!creatorTableBody) return;
   const search = searchCreatorInput ? searchCreatorInput.value.toLowerCase() : '';
   const filtered = creators.filter(c => {
     const matchList = activeListId === 'all' || c.creator_list_id == activeListId;
     const matchPlatform = activePlatform === 'all' || c.platform === activePlatform;
     const matchEmail = !onlyWithEmail || (c.email && c.email.trim() !== '');
     const matchSearch = c.name.toLowerCase().includes(search) || (c.email || '').toLowerCase().includes(search);
     return matchList && matchPlatform && matchEmail && matchSearch;
   });

   if (showingInfo) {
     showingInfo.textContent = `Showing ${filtered.length} of ${creators.length}`;
   }

   if (filtered.length === 0) {
     creatorTableBody.innerHTML = `
       <tr>
         <td colspan="6" class="text-center text-muted py-5">Belum ada creator di list ini.</td>
       </tr>`;
     return;
   }

   creatorTableBody.innerHTML = filtered.map(c => {
     const safeAttrName = String(c.name).replace(/"/g, '&quot;');
     const deleteAction = destroyCreatorUrlTemplate.replace('__ID__', c.id);
     return `
     <tr>
       <td>
         <div class="d-flex align-items-center gap-2">
           <img src="https://ui-avatars.com/api/?name=${encodeURIComponent(c.name)}&background=random" class="creator-avatar" alt="${safeAttrName}" />
           <div>
             <div class="fw-semibold text-dark">${c.name}</div>
             <span class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-${c.platform}"></i> ${c.platform}</span>
           </div>
         </div>
       </td>
       <td class="text-end fw-semibold">${c.followers}</td>
       <td class="text-end">${c.engagement}</td>
       <td class="text-muted">${c.email || '-'}</td>
       <td class="text-muted">${c.notes || '<span class="text-secondary opacity-50">-</span>'}</td>
       <td class="text-center">
         <form method="POST" action="${deleteAction}" class="m-0 d-inline delete-creator-form" data-name="${safeAttrName}">
           <input type="hidden" name="_token" value="{{ csrf_token() }}">
           <input type="hidden" name="_method" value="DELETE">
           <button type="submit" class="btn btn-sm text-danger border-0 px-2" title="Hapus Creator">
             <i class="bi bi-trash"></i>
           </button>
         </form>
       </td>
     </tr>`;
   }).join('');
 }

    if (searchListInput) {
      searchListInput.addEventListener('input', e => renderLists(e.target.value));
    }
    if (searchCreatorInput) {
      searchCreatorInput.addEventListener('input', renderCreators);
    }

    document.querySelectorAll('.platform-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        document.querySelectorAll('.platform-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        activePlatform = this.dataset.platform;
        renderCreators();
      });
    });

    if (filterEmailBtn) {
      filterEmailBtn.addEventListener('click', function () {
        onlyWithEmail = !onlyWithEmail;
        this.classList.toggle('active', onlyWithEmail);
        renderCreators();
      });
    }

    if (creatorTableBody) {
   creatorTableBody.addEventListener('submit', function (e) {
     const form = e.target.closest('.delete-creator-form');
     if (!form) return;
     const name = form.dataset.name || 'creator ini';
     if (!confirm(`Yakin ingin menghapus creator "${name}"?`)) {
       e.preventDefault();
     }
   });
 }

    renderLists();
    renderCreators();
  });
</script>
@endsection