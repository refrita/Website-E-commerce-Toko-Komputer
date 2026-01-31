@extends('layouts.template')

@section('content')
<div class="container py-4">
  <div class="row">
    <div class="col-12">
      <h2 class="section-title">{{ $title ?? 'Kategori Produk' }}</h2>
      <div class="row mt-3">
        @forelse($itemkategori as $kategori)
        <div class="col-12 col-md-4 mb-4">
          <a href="{{ url('kategori/'.$kategori->slug_kategori) }}" class="text-decoration-none">
            <div class="card card-modern">
              <div class="media-4x3">
                @if($kategori->foto != null)
                <img src="{{ \Storage::url($kategori->foto) }}" alt="{{ $kategori->nama_kategori }}">
                @else
                <img src="{{ asset('images/slide1.jpg') }}" alt="{{ $kategori->nama_kategori }}">
                @endif
              </div>
              <div class="card-body">
                <div class="product-name">{{ $kategori->nama_kategori }}</div>
                <div class="product-meta">Lihat koleksi</div>
              </div>
            </div>
          </a>
        </div>
        @empty
        <div class="col-12"><p>Tidak ada kategori untuk ditampilkan.</p></div>
        @endforelse
      </div>
    </div>
  </div>
</div>

@push('styles')
<style>
.media-4x3{position:relative;width:100%;padding-top:75%;background:#f1f5f9}
.media-4x3 img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.badge-float{position:absolute;top:14px;left:14px;z-index:2;border-radius:999px;padding:.4rem .6rem}
.product-name{font-weight:700;margin-bottom:.35rem;color:#0f172a;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.product-meta{color:#64748b;font-size:.875rem}
.price{font-weight:800;font-size:1.05rem}
.btn-icon{width:42px;height:42px;display:flex;align-items:center;justify-content:center;border-radius:12px}
.card-modern{border-radius:18px;border:1px solid rgba(20,99,255,.10);overflow:hidden;box-shadow:0 14px 40px rgba(15,76,129,.10);transition:transform .2s ease,box-shadow .2s ease;height:100%}
.card-modern:hover{transform:translateY(-4px);box-shadow:0 20px 55px rgba(15,76,129,.16)}
</style>
@endpush

@endsection