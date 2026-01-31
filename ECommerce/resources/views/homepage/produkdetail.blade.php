@extends('layouts.template')
@section('content')
<div class="container py-4">
  <div class="row mt-4">
    <div class="col col-lg-8 col-md-8">
      <div id="carousel" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
        @if($itemproduk->images->count() > 0)
          @foreach($itemproduk->images as $index => $image)
          @if($index == 0)
          <div class="carousel-item active">
              <img src="{{ \Storage::url($image->foto) }}" class="d-block w-100" alt="...">
          </div>
          @else
          <div class="carousel-item">
              <img src="{{ \Storage::url($image->foto) }}" class="d-block w-100" alt="...">
          </div>
          @endif
          @endforeach
        @else
          <div class="carousel-item active">
              @if($itemproduk->foto != null)
              <img src="{{ \Storage::url($itemproduk->foto) }}" class="d-block w-100" alt="...">
              @else
              <img src="{{ asset('images/bag.jpg') }}" class="d-block w-100" alt="...">
              @endif
          </div>
        @endif
        </div>
        <a class="carousel-control-prev" href="#carousel" role="button" data-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carousel" role="button" data-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="sr-only">Next</span>
        </a>
      </div>
    </div>
    <!-- deskripsi produk -->
    <div class="col col-lg-4 col-md-4">
      <div class="row">
        <div class="col">
          <div class="card shadow-sm">
            <div class="card-body">
              @if(count($errors) > 0)
              @foreach($errors->all() as $error)
                  <div class="alert alert-warning">{{ $error }}</div>
              @endforeach
              @endif
              @if ($message = Session::get('error'))
                  <div class="alert alert-warning">
                      <p>{{ $message }}</p>
                  </div>
              @endif
              @if ($message = Session::get('success'))
                  <div class="alert alert-success">
                      <p>{{ $message }}</p>
                  </div>
              @endif
              <span class="badge badge-primary mb-2">{{ $itemproduk->kategori->nama_kategori }}</span>
              <h5 class="font-weight-bold">{{ $itemproduk->nama_produk }}</h5>
              <!-- cek apakah ada promo -->
              @if($itemproduk->promo != null)
              <p class="mt-3">
                <del class="text-muted">Rp. {{ number_format($itemproduk->promo->harga_awal, 0, ',', '.') }}</del>
                <br />
                <span class="price text-danger">Rp. {{ number_format($itemproduk->promo->harga_akhir, 0, ',', '.') }}</span>
              </p>
              @else
              <p class="price mt-3">
                Rp. {{ number_format($itemproduk->harga, 0, ',', '.') }}
              </p>
              @endif
              
              <button type="button" class="btn btn-sm btn-outline-secondary">
                <i class="far fa-heart"></i> Tambah ke wishlist
              </button>
            </div>
          </div>
        </div>
      </div>
      <div class="row mt-4">
        <div class="col">
          <div class="card shadow-sm">
            <div class="card-body">
            <form action="{{ route('cartdetail.store') }}" method="POST">
              @csrf
              <input type="hidden" name="produk_id" value={{$itemproduk->id}}>
              <button class="btn btn-block btn-primary" type="submit">
              <i class="fa fa-shopping-cart"></i> Tambahkan Ke Keranjang
              </button>
            </form>
              <a href="{{ route('alamatpengiriman.index') }}" class="btn btn-block btn-danger mt-3">
              <i class="fa fa-shopping-basket"></i> Beli Sekarang
              </a>
            </div>
            <div class="card-footer bg-light">
              <div class="row text-center">
                <div class="col">
                  <i class="fa fa-truck-moving text-primary"></i> 
                  <p class="small mb-0">Pengiriman Cepat</p>
                </div>
                <div class="col">
                  <i class="fa fa-calendar-week text-primary"></i> 
                  <p class="small mb-0">Garansi 7 hari</p>
                </div>
                <div class="col">
                  <i class="fa fa-money-bill text-primary"></i> 
                  <p class="small mb-0">Pembayaran Aman</p>
                </div>
              </div>            
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="row mt-4">
    <div class="col">
      <div class="card shadow-sm">
        <div class="card-header font-weight-bold">
          Deskripsi
        </div>
        <div class="card-body">
          {{ $itemproduk->deskripsi_produk }}
        </div>
      </div>
    </div>
  </div>
</div>


@endsection
