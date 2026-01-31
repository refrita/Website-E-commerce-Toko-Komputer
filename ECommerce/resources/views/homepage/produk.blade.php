@extends('layouts.template')

@section('content')
<div class="container py-4">
  <div class="row">
    <div class="col-md-3">
      <h5 class="mb-3">Kategori</h5>
      <ul class="list-group">
        @foreach($listkategori as $kategori)
          <li class="list-group-item p-2"><a href="{{ url('kategori/'.$kategori->slug_kategori) }}">{{ $kategori->nama_kategori }}</a></li>
        @endforeach
      </ul>
    </div>

    <div class="col-md-9">
      <h2 class="section-title">{{ $title ?? 'Produk' }}</h2>
      <div class="row mt-3">
        @forelse($itemproduk as $produk)
        <div class="col-12 col-md-4 mb-4">
          <div class="card card-modern h-100">
            <div class="position-relative">
              @if($produk->promo != null)
                <span class="badge badge-danger badge-float">-{{ $produk->promo->diskon_persen }}%</span>
              @endif
              <a href="{{ url('produk/'.$produk->slug_produk) }}">
                <div class="media-4x3">
                  @if($produk->foto != null)
                  <img src="{{ \Storage::url($produk->foto) }}" alt="{{ $produk->nama_produk }}">
                  @else
                  <img src="{{ asset('images/slide1.jpg') }}" alt="{{ $produk->nama_produk }}">
                  @endif
                </div>
              </a>
            </div>

            <div class="card-body d-flex flex-column justify-content-between">
              <div>
                <a href="{{ url('produk/'.$produk->slug_produk) }}" class="text-decoration-none text-dark">
                  <div class="product-name">{{ $produk->nama_produk }}</div>
                </a>
                <div class="product-meta mb-2">★ 4.8 • Terjual 120+</div>
              </div>

              <div class="d-flex justify-content-between align-items-center">
                <div class="price">
                  @if($produk->promo != null)
                    <del class="text-muted">Rp. {{ number_format($produk->promo->harga_awal, 0, ',', '.') }}</del>
                    <div class="text-danger">Rp. {{ number_format($produk->promo->harga_akhir, 0, ',', '.') }}</div>
                  @else
                    Rp. {{ number_format($produk->harga, 0, ',', '.') }}
                  @endif
                </div>

                <div class="d-flex">
                  <button class="btn btn-light btn-icon border mr-2" aria-label="Wishlist">
                    <i class="far fa-heart"></i>
                  </button>
                  <a href="{{ url('produk/'.$produk->slug_produk) }}" class="btn btn-primary font-weight-bold">
                    Tambah
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        @empty
        <div class="col-12"><p>Tidak ada produk untuk ditampilkan.</p></div>
        @endforelse
      </div>

      <div class="d-flex justify-content-center">
        {{ $itemproduk->links() }}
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