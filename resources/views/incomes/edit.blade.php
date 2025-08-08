@extends('layouts.admin')

@push('styles')
<style>
    .dropdown-menu.show {
        display: block;
        max-height: 350px;
        overflow-y: auto;
    }
    .dropdown-menu {
        padding: 0;
    }
    .category-table {
        margin-bottom: 0;
    }
    .category-table td {
        vertical-align: middle;
        padding: 0.75rem 1.25rem; /* Base padding for all cells */
    }
    /* Target the first cell specifically for left padding */
    .category-table td:first-child {
        padding-left: 1.5rem; /* Add more space on the very left */
    }
    .category-table tr {
        cursor: pointer;
    }
    .category-table tr:hover {
        background-color: #f8f9fa;
    }
    /* Container for checkbox and label to align them */
    .checkbox-container {
        display: flex;
        align-items: center;
        gap: 1.25rem; /* Space between checkbox and text */
    }
    /* Custom larger checkbox */
    .category-checkbox {
        transform: scale(1.6); /* Increased size */
        position: relative;
    }
    .category-label {
        font-size: 0.9rem;
        margin-bottom: 0;
        font-weight: 500;
        color: #495057;
    }
</style>
@endpush

@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="card-title">Edit Data Pemasukan</h4>
        <p class="card-description">
            Ubah data pada form di bawah ini.
        </p>
        <form action="{{ route('incomes.update', $income->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label>Kategori Pemasukan (Bisa pilih lebih dari satu)</label>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle w-100 text-left" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Pilih Kategori
                            </button>
                            <div class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
                                <table class="table table-hover category-table">
                                    <tbody>
                                        @foreach ($categories as $category)
                                            <tr onclick="toggleCheckbox('category{{ $category->id }}')">
                                                <td>
                                                    <div class="checkbox-container">
                                                        <input class="form-check-input category-checkbox" type="checkbox" name="category_ids[]" value="{{ $category->id }}" id="category{{ $category->id }}"
                                                            {{ in_array($category->id, $selectedCategoryIds ?? []) ? 'checked' : '' }} onclick="event.stopPropagation();">
                                                        <label class="form-check-label category-label" for="category{{ $category->id }}">
                                                            {{ $category->nama }}
                                                        </label>
                                                    </div>
                                                </td>
                                                <td class="text-right">
                                                    <label class="form-check-label category-label" for="category{{ $category->id }}">
                                                        Rp {{ number_format($category->biaya) }}
                                                    </label>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @error('category_ids')
                             <small class="text-danger mt-1 d-block">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan (Opsional)</label>
                        <textarea class="form-control" name="keterangan" rows="8">{{ old('keterangan', $income->keterangan) }}</textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="tanggal_pemasukan">Tanggal Pemasukan</label>
                        <input type="date" class="form-control" name="tanggal_pemasukan" value="{{ old('tanggal_pemasukan', $income->tanggal_pemasukan) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="metode_pembayaran">Metode Pembayaran</label>
                        <select class="form-control" name="metode_pembayaran" required>
                            <option value="Tunai" {{ old('metode_pembayaran', $income->metode_pembayaran) == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                            <option value="Transfer" {{ old('metode_pembayaran', $income->metode_pembayaran) == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                        </select>
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-primary w-100 mb-2">Simpan Perubahan</button>
                    <a href="{{ route('incomes.index') }}" class="btn btn-light w-100">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Function to toggle checkbox when row is clicked
    function toggleCheckbox(id) {
        var checkbox = $('#' + id);
        checkbox.prop('checked', !checkbox.prop('checked')).trigger('change');
    }

    $(document).ready(function() {
        // Prevent dropdown from closing when clicking on an item inside the table
        $('.dropdown-menu table').on('click', function(e) {
            e.stopPropagation();
        });

        // Update button text with the count of selected items
        function updateSelectedCount() {
            var count = $('.dropdown-menu input[type="checkbox"]:checked').length;
            if (count === 0) {
                $('#dropdownMenuButton').text('Pilih Kategori');
            } else {
                $('#dropdownMenuButton').text(count + ' Kategori Dipilih');
            }
        }

        $('.dropdown-menu input[type="checkbox"]').on('change', function() {
            updateSelectedCount();
        });

        // Initial count update for the edit page
        updateSelectedCount();
    });
</script>
@endpush
