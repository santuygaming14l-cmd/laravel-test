@extends('templates.layout')

@section('content')
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Products</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Products</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProductModal">
              <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
              PRODUCT
            </button>
          </div>

          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <div></div>
            </div>

            @php
              $products = $products ?? \App\Models\Product::latest()->paginate(10);
            @endphp

            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($products as $product)
                    <tr>
                      <td>{{ $loop->iteration }}</td>
                      <td>{{ $product->name }}</td>
                      <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                      <td>{{ $product->stock }}</td>
                      <td>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-info btn-sm">Edit</a>
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Delete</button>
                        </form>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="5" class="text-center">Belum ada data produk</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>

            
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modal')
    @includeIf('products.modal')
@endsection

@push('style')
<style>
  .app-main {
    background: #1f2328;
  }

  .card {
    background: rgba(31, 35, 40, 0.96);
    border: 1px solid rgba(255, 255, 255, 0.08);
    color: #f3f5f7;
  }

  .card-header {
    background: rgba(20, 23, 27, 0.95);
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  }

  .btn-primary {
    background: #0d6efd;
    border-color: #0d6efd;
  }

  .table {
    color: #f3f5f7;
  }

  .table thead th {
    background: rgba(36, 40, 45, 0.95);
    color: #f3f5f7;
    border-color: rgba(255, 255, 255, 0.08);
  }

  .table tbody td {
    background: rgba(31, 35, 40, 0.7);
    border-color: rgba(255, 255, 255, 0.08);
  }

  .table-hover tbody tr:hover td {
    background: rgba(47, 52, 59, 0.9);
  }
</style>
@endpush

@push('script')
<script>
  const statusBadge = (cell) => {
    const map = {
      Active: 'success',
      Inactive: 'info',
      Suspended: 'secondary'
    };

    return `<span class="badge text-bg-${map[cell] ?? 'secondary'}">${cell}</span>`;
  };
</script>
@endpush