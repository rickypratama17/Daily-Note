@extends('dashboardPage')

@section('content')
    <div class="min-h-full">
        <div class="w-full min-h-full bg-white shadow-lg rounded-xl p-6 md:p-12">
            <h1 class="text-2xl font-bold">Add Activity</h1>

            <form action="" class="mt-6 flex flex-col gap-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-select-field label="Kategori" name="category" required>
                        <option value="pending">Gaming</option>
                        <option value="done">Coding</option>
                    </x-select-field>
                    <x-select-field label="Detail" name="detail" required>
                        <option value="pending">Genshin Impact</option>
                        <option value="done">Project Daily Note</option>
                    </x-select-field>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <x-input-field label="Tanggal" type="date" name="date" required />
                    <x-input-field label="Jam Mulai" type="time" name="start_time" required />
                    <x-input-field label="Jam Selesai" type="time" name="end_time" required />
                </div>

                <div>
                    <x-input-field label="Deskripsi" type="text" name="description" required />
                </div>

                <div class="md:w-48 md:self-end">
                    <x-button type="submit">
                        Simpan
                    </x-button>
                </div>

            </form>
        </div>
    </div>
@endsection