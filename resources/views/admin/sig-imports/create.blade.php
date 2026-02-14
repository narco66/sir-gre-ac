@extends('layouts.admin')

@section('title', 'Nouvel import SIG')
@section('header', 'Nouvel import SIG')

@section('content')
    <div class="max-w-3xl">
        <form method="POST" action="{{ route('admin.sig-imports.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Source</label>
                    <input type="text" name="source_name" value="{{ old('source_name') }}" required class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Pays</label>
                        <select name="country_id" class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Global</option>
                            @foreach($countries as $country)
                                <option value="{{ $country->id }}" @selected(old('country_id') == $country->id)>{{ $country->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Type de donnees</label>
                        <select name="data_type" required class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            <option value="hydrographie">Hydrographie</option>
                            <option value="stations">Stations</option>
                            <option value="qualite_eau">Qualite eau</option>
                            <option value="infrastructures">Infrastructures</option>
                            <option value="risques">Risques</option>
                            <option value="administration">Administration</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Date de collecte</label>
                    <input type="date" name="collected_at" value="{{ old('collected_at') }}" class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Fichier (shp zip, geojson, gpkg, csv)</label>
                    <input type="file" name="dataset_file" required class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700">Notes</label>
                    <textarea name="notes" rows="3" class="mt-1 w-full rounded-md border-slate-300 focus:border-blue-500 focus:ring-blue-500">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.sig-imports.index') }}" class="px-4 py-2 bg-slate-200 text-slate-800 rounded-lg hover:bg-slate-300">Annuler</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Enregistrer</button>
            </div>
        </form>
    </div>
@endsection
