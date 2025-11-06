@extends('admin.layout.main')

@section('title', 'Calendar | Upcube Admin')

@push('head')
<!-- FullCalendar CSS -->
<link href="{{ asset('assets/admin/libs/fullcalendar/main.min.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="page-content">
    <div class="container-fluid">

        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Calendar</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="#">Upcube</a></li>
                            <li class="breadcrumb-item active">Calendar</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Calendar & Sidebar -->
        <div class="row mb-4">
            <!-- Sidebar / External Events -->
            <div class="col-xl-3">
                <div class="card h-100">
                    <div class="card-body">
                        <button type="button" class="btn btn-primary waves-effect w-100 mb-3" id="btn-new-event" data-bs-toggle="modal" data-bs-target="#event-modal">
                            Create New Event
                        </button>
                        <div id="external-events">
                            <p class="text-muted">Drag and drop your event or click in the calendar</p>
                            <div class="external-event fc-event bg-success" data-class="bg-success"><i class="mdi mdi-checkbox-blank-circle me-2"></i>New Event Planning</div>
                            <div class="external-event fc-event bg-info" data-class="bg-info"><i class="mdi mdi-checkbox-blank-circle me-2"></i>Meeting</div>
                            <div class="external-event fc-event bg-warning" data-class="bg-warning"><i class="mdi mdi-checkbox-blank-circle me-2"></i>Generating Reports</div>
                            <div class="external-event fc-event bg-danger" data-class="bg-danger"><i class="mdi mdi-checkbox-blank-circle me-2"></i>Create New theme</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Calendar -->
            <div class="col-xl-9">
                <div class="card mb-0">
                    <div class="card-body">
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>
        </div>

        <div style="clear:both"></div>

        <!-- Modal Add/Edit Event -->
        <div class="modal fade" id="event-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header py-3 px-4">
                        <h5 class="modal-title" id="modal-title">Event</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <form id="form-event" class="needs-validation" novalidate>
                            <input type="hidden" id="eventid" name="eventid">
                            <div class="mb-3">
                                <label class="form-label">Event Name</label>
                                <input type="text" class="form-control" id="event-title" name="title" placeholder="Insert Event Name" required>
                                <div class="invalid-feedback">Please provide a valid event name</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select id="event-category" name="category" class="form-select">
                                    <option selected>--Select--</option>
                                    <option value="bg-danger">Danger</option>
                                    <option value="bg-success">Success</option>
                                    <option value="bg-primary">Primary</option>
                                    <option value="bg-info">Info</option>
                                    <option value="bg-dark">Dark</option>
                                    <option value="bg-warning">Warning</option>
                                </select>
                                <div class="invalid-feedback">Please select a valid event category</div>
                            </div>
                            <div class="d-flex justify-content-between mt-3">
                                <button type="button" class="btn btn-danger" id="btn-delete-event">Delete</button>
                                <div>
                                    <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success" id="btn-save-event">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<!-- FullCalendar JS -->
<script src="{{ asset('assets/admin/libs/fullcalendar/main.min.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        editable: true,
        droppable: true,
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        events: [], // bisa fetch via AJAX
        drop: function(info) {
            // saat drop dari external event
            alert('Dropped event: ' + info.draggedEl.innerText);
        }
    });

    calendar.render();

    // External Events
    var externalEvents = document.querySelectorAll('#external-events .external-event');
    externalEvents.forEach(function(el) {
        new FullCalendar.Draggable(el, {
            itemSelector: '.external-event',
            eventData: function(eventEl) {
                return {
                    title: eventEl.innerText.trim(),
                    className: eventEl.getAttribute('data-class')
                };
            }
        });
    });

    // Form Submit Example
    document.getElementById('form-event').addEventListener('submit', function(e) {
        e.preventDefault();
        var title = document.getElementById('event-title').value;
        var category = document.getElementById('event-category').value;
        if(title) {
            calendar.addEvent({
                title: title,
                className: category,
                start: new Date()
            });
            $('#event-modal').modal('hide');
            this.reset();
        }
    });
});
</script>
@endpush
