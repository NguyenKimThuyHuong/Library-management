{{-- search-book-user.blade.php - Migrated to Master Layout --}}
@extends('user.layouts.master')

@section('title', 'Tra cứu sách')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/search-book-user.css') }}" />
@endpush

@section('content')
<section class="cta-section">
    <h2>Tra cứu sách</h2>
    <p>Tìm kiếm trong kho tàng tri thức với hàng nghìn đầu sách</p>
    <div class="search-box">
        <form action="{{ route('user.search-book-user') }}" method="GET">
            <input type="text" name="q" placeholder="Tìm kiếm theo tên sách, tác giả..." value="{{ request('q') }}">
            <select name="category">
                <option value="">Tất cả</option>
                {{-- $categories is now provided by View Composer in AppServiceProvider --}}
                @foreach($categories as $cat)
                <option value="{{ $cat->idDanhMuc }}" {{ request('category') == $cat->idDanhMuc ? 'selected' : '' }}>{{ $cat->tenDanhMuc }}</option>
                @endforeach
            </select>
            <button type="submit" class="search-btn">
                <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                Tìm kiếm
            </button>
        </form>
    </div>
</section>

<section class="favorite-books">
    <div class="section-header">
        <div>
            <h2>Sách</h2>
            <p>Danh sách sách hiện có trong thư viện</p>
        </div>
    </div>

    <section class="book-list">
        @forelse ($books as $book)
        <div class="book-card">
            <div class="book-img">
                <img src="{{ $book->anhBia ? asset($book->anhBia) : asset('images/default-book.jpg') }}" alt="{{ $book->tenSach }}">
            </div>
            <div class="tag-status-container">
                <span class="book-tag purple">{{ $book->danhMuc->tenDanhMuc ?? $book->tenDanhMuc ?? 'Chưa phân loại' }}</span>
                <span class="book-status">
                    @if ($book->trangThai === 'available')
                    Có sẵn
                    @else
                    Hết sách
                    @endif
                </span>
            </div>

            <h3 class="book-title">{{ $book->tenSach }}</h3>
            <p class="book-author">Tác giả: {{ $book->tacGia ?? 'Không rõ' }}</p>
            <p class="book-year">Năm xuất bản: {{ $book->namXuatBan ?? 'Không rõ' }}</p>
            <p class="book-info">{{ $book->moTa ?? 'Chưa có mô tả' }}</p>

            <div class="book-action">
                @if ($book->trangThai === 'available')
                <button class="borrow-btn" onclick="borrowBook('{{ $book->idSach }}')">Mượn ngay</button>
                @else
                <button class="borrow-btn disabled-btn">Mượn ngay</button>
                <button class="reserve-btn" onclick="reserveBook('{{ $book->idSach }}')">
                    <svg xmlns="http://www.w3.org/2000/svg" class="reserve-icon" width="19" height="19"
                        viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z" />
                    </svg>
                </button>
                @endif
            </div>
        </div>
        @empty
        <p>Không tìm thấy sách nào.</p>
        @endforelse
    </section>
</section>
@endsection

@push('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
const borrowBookBaseUrl = "{{ route('borrow.book', ['id' => '__ID__']) }}";
const reserveBookBaseUrl = "{{ route('reserve.book', ['id' => '__ID__']) }}";

function borrowBook(bookId) {
    fetch(borrowBookBaseUrl.replace('__ID__', bookId), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => alert(data.message))
    .catch(err => alert('Đã có lỗi xảy ra!'));
}

function reserveBook(bookId) {
    fetch(reserveBookBaseUrl.replace('__ID__', bookId), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => alert(data.message))
    .catch(err => alert('Đã có lỗi xảy ra!'));
}
</script>
@endpush
