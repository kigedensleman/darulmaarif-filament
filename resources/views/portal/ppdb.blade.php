@extends('layouts.portal')
@section('content')
    <div class="card">
        <h1>Formulir PPDB — {{ $currentUnit->name }}</h1>
        <form method="POST" action="/ppdb">
            @csrf
            <label>Jenjang
                <select name="unit" required>
                    <option value="paud-tk" @selected($defaultUnitCode === 'paud-tk')>PAUD &amp; TK</option>
                    <option value="tpq-mdtu" @selected($defaultUnitCode === 'tpq-mdtu')>TPQ &amp; MDTU</option>
                    <option value="mts" @selected($defaultUnitCode === 'mts')>MTs</option>
                </select>
            </label>
            <label>Nama Lengkap Calon Siswa <input type="text" name="full_name" value="{{ old('full_name') }}" required></label>
            <label>Jenis Kelamin
                <select name="gender" required>
                    <option value="L" @selected(old('gender') === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('gender') === 'P')>Perempuan</option>
                </select>
            </label>
            <label>Nama Orang Tua / Wali <input type="text" name="parent_name" value="{{ old('parent_name') }}" required></label>
            <label>No. HP / WhatsApp <input type="text" name="parent_phone" value="{{ old('parent_phone') }}" required></label>
            <label>Alamat <textarea name="address" rows="3" required>{{ old('address') }}</textarea></label>
            <button class="btn" type="submit">Kirim Pendaftaran ke SMART</button>
        </form>
    </div>
@endsection
