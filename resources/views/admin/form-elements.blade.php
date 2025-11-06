@extends('admin.layout.main')

@section('title', 'Form Elements | Upcube Admin')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Forms Elements</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Forms</a></li>
                                <li class="breadcrumb-item active">Forms Elements</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            {{-- Textual inputs --}}
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Textual inputs</h4>
                            <p class="card-title-desc">Examples of <code>.form-control</code> applied to HTML5 input types.</p>

                            @php
                            $textInputs = [
                                ['label' => 'Text', 'type' => 'text', 'placeholder' => 'Artisanal kale', 'id' => 'example-text-input'],
                                ['label' => 'Search', 'type' => 'search', 'placeholder' => 'How do I shoot web', 'id' => 'example-search-input'],
                                ['label' => 'Email', 'type' => 'email', 'placeholder' => 'bootstrap@example.com', 'id' => 'example-email-input'],
                                ['label' => 'URL', 'type' => 'url', 'placeholder' => 'https://getbootstrap.com', 'id' => 'example-url-input'],
                                ['label' => 'Telephone', 'type' => 'tel', 'placeholder' => '1-(555)-555-5555', 'id' => 'example-tel-input'],
                                ['label' => 'Password', 'type' => 'password', 'value' => 'hunter2', 'id' => 'example-password-input'],
                                ['label' => 'Number', 'type' => 'number', 'value' => '42', 'id' => 'example-number-input'],
                                ['label' => 'Date and time', 'type' => 'datetime-local', 'value' => '2011-08-19T13:45:00', 'id' => 'example-datetime-local-input'],
                                ['label' => 'Date', 'type' => 'date', 'value' => '2011-08-19', 'id' => 'example-date-input'],
                                ['label' => 'Month', 'type' => 'month', 'value' => '2020-03', 'id' => 'example-month-input'],
                                ['label' => 'Week', 'type' => 'week', 'value' => '2020-W14', 'id' => 'example-week-input'],
                                ['label' => 'Time', 'type' => 'time', 'value' => '13:45:00', 'id' => 'example-time-input'],
                                ['label' => 'Color', 'type' => 'color', 'value' => '#0f9cf3', 'id' => 'example-color-input', 'class' => 'form-control form-control-color w-100']
                            ];
                            @endphp

                            @foreach($textInputs as $input)
                            <div class="row mb-3">
                                <label for="{{ $input['id'] }}" class="col-sm-2 col-form-label">{{ $input['label'] }}</label>
                                <div class="col-sm-10">
                                    <input 
                                        class="form-control {{ $input['class'] ?? '' }}" 
                                        type="{{ $input['type'] }}" 
                                        id="{{ $input['id'] }}" 
                                        placeholder="{{ $input['placeholder'] ?? '' }}" 
                                        value="{{ $input['value'] ?? '' }}"
                                    >
                                </div>
                            </div>
                            @endforeach

                            {{-- Select --}}
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Select</label>
                                <div class="col-sm-10">
                                    <select class="form-select">
                                        <option selected>Open this select menu</option>
                                        <option value="1">One</option>
                                        <option value="2">Two</option>
                                        <option value="3">Three</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            {{-- Sizing --}}
            <div class="row">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Sizing</h4>
                            <p class="card-title-desc">Set heights using <code>.form-control-lg</code> or <code>.form-control-sm</code>.</p>
                            <input class="form-control mb-3" type="text" placeholder="Default input">
                            <input class="form-control form-control-sm mb-3" type="text" placeholder=".form-control-sm">
                            <input class="form-control form-control-lg" type="text" placeholder=".form-control-lg">
                        </div>
                    </div>
                </div>

                {{-- Range --}}
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Range Inputs</h4>
                            <p class="card-title-desc">Set horizontally scrollable range inputs.</p>
                            <input type="range" class="form-range mb-3" id="formControlRange">
                            <input type="range" class="form-range mb-3" id="customRange1">
                            <input type="range" class="form-range" min="0" max="5" id="customRange2">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Checkboxes & Radios --}}
            <div class="row">
                <div class="col-xl-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Checkboxes</h4>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="formCheck1">
                                <label class="form-check-label" for="formCheck1">Form Checkbox</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="formCheck2" checked>
                                <label class="form-check-label" for="formCheck2">Form Checkbox checked</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-4">Radios</h4>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="formRadios" id="formRadios1" checked>
                                <label class="form-check-label" for="formRadios1">Form Radio</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="formRadios" id="formRadios2">
                                <label class="form-check-label" for="formRadios2">Form Radio unchecked</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Switches & File --}}
            <div class="row">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Switches</h4>
                            <div class="form-check form-switch mb-3">
                                <input type="checkbox" class="form-check-input" id="customSwitch1" checked>
                                <label class="form-check-label" for="customSwitch1">Toggle this switch element</label>
                            </div>
                            <div class="form-check form-switch">
                                <input type="checkbox" class="form-check-input" id="customSwitch2" disabled>
                                <label class="form-check-label" for="customSwitch2">Disabled switch element</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">File browser</h4>
                            <div class="input-group">
                                <input type="file" class="form-control" id="customFile">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div> <!-- container-fluid -->
    </div> <!-- page-content -->

    <footer class="footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <script>document.write(new Date().getFullYear())</script> © Upcube.
                </div>
                <div class="col-sm-6">
                    <div class="text-sm-end d-none d-sm-block">
                        Crafted with <i class="mdi mdi-heart text-danger"></i> by Themesdesign
                    </div>
                </div>
            </div>
        </div>
    </footer>
</div>
@endsection
