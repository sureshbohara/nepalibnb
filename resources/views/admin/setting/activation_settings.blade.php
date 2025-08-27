@extends('layouts.app')

@section('title', 'Visibility Settings')

@section('content')
<main class="page-content">
    <x-breadcrumb :title="'Settings'" :subTitle="'Visibility Settings'" :breadcrumbItems="['Dashboard', 'Settings']" />

    <!-- Main Card -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-custom text-light d-flex align-items-center justify-content-between py-2">
            <h5 class="mb-0">Visibility Settings</h5>
        </div>

        <form id="updateSetting" method="POST">
            @csrf
            <div class="card-body p-4">
                <div class="mb-4">
                    <h6 class="mb-3">Configure visibility, titles, and subtitles for each section</h6>
                </div>

                @php
                $sections = [
                    1 => 'Banner',
                    2 => 'Info',
                    3 => 'Service',
                    4 => 'Gallery',
                    5 => 'Fleets',
                    6 => 'Review',
                    7 => 'Service Area',
                    8 => 'Other',
                ];
                @endphp

                @foreach ($sections as $index => $name)
                    <div class="row g-4 mb-4 pb-4 border-bottom">
                        <div class="col-12">
                            <h6 class="mb-3">{{ $name }}</h6>
                        </div>
                        
                        <!-- Title -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title{{ $index }}" class="form-label">Title</label>
                                <input type="text"
                                       class="form-control"
                                       id="title{{ $index }}"
                                       name="title{{ $index }}"
                                       placeholder="Enter title for {{ $name }}"
                                       value="{{ old('title' . $index, $setting->{'title' . $index} ?? '') }}">
                            </div>
                        </div>

                        <!-- Subtitle -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="sub_title{{ $index }}" class="form-label">Subtitle</label>
                                <input type="text"
                                       class="form-control"
                                       id="sub_title{{ $index }}"
                                       name="sub_title{{ $index }}"
                                       placeholder="Enter subtitle for {{ $name }}"
                                       value="{{ old('sub_title' . $index, $setting->{'sub_title' . $index} ?? '') }}">
                            </div>
                        </div>

                        <!-- Visibility Checkbox -->
                        <div class="col-12">
                            <div class="form-check">
                                <input type="hidden" name="is_section{{ $index }}" value="0">
                                <input class="form-check-input"
                                       type="checkbox"
                                       id="is_section{{ $index }}"
                                       name="is_section{{ $index }}"
                                       value="1"
                                       {{ old('is_section' . $index, $setting->{'is_section' . $index} ?? 0) == 1 ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_section{{ $index }}">
                                    Section Visibility
                                </label>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="card-footer bg-white p-3">
                <button type="submit" class="btn btn-primary">
                    Save & Update Settings
                </button>
            </div>
        </form>
    </div>
</main>
@endsection