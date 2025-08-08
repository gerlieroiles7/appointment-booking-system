@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0">
                <i class="fas fa-calendar-alt me-3" style="color: #667eea;"></i>
                Appointments Dashboard
            </h1>
            <p class="text-muted mb-0">Manage and monitor all appointment bookings</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" onclick="window.location.reload()">
                <i class="fas fa-sync-alt me-2"></i>Refresh
            </button>
            <button class="btn btn-primary" data-toggle="modal" data-target="#appointmentModal">
                <i class="fas fa-plus me-2"></i>New Appointment
            </button>
        </div>
    </div>
    
    @if (session('success'))
        <div class="alert alert-success alert-dismissable mt-3 fade-in">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <i class="fas fa-check-circle me-2"></i>
            <strong>{{ session('success') }}</strong>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show mt-3 fade-in" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
@stop

@section('content')
    <!-- Dashboard Stats Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-primary slide-in-left">
                <div class="inner">
                    <h3>{{ $totalAppointments ?? 0 }}</h3>
                    <p>Total Appointments</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-success slide-in-left" style="animation-delay: 0.1s;">
                <div class="inner">
                    <h3>{{ $confirmedAppointments ?? 0 }}</h3>
                    <p>Confirmed</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-warning slide-in-left" style="animation-delay: 0.2s;">
                <div class="inner">
                    <h3>{{ $pendingAppointments ?? 0 }}</h3>
                    <p>Pending</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-info slide-in-left" style="animation-delay: 0.3s;">
                <div class="inner">
                    <h3>{{ $todayAppointments ?? 0 }}</h3>
                    <p>Today's Appointments</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Dashboard Stats Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-success slide-in-left" style="animation-delay: 0.4s;">
                <div class="inner">
                    <h3>{{ $completedAppointments ?? 0 }}</h3>
                    <p>Completed</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-double"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-danger slide-in-left" style="animation-delay: 0.5s;">
                <div class="inner">
                    <h3>{{ $cancelledAppointments ?? 0 }}</h3>
                    <p>Cancelled</p>
                </div>
                <div class="icon">
                    <i class="fas fa-times-circle"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-secondary slide-in-left" style="animation-delay: 0.6s;">
                <div class="inner">
                    <h3>{{ $thisWeekAppointments ?? 0 }}</h3>
                    <p>This Week</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar-week"></i>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-gradient-dark slide-in-left" style="animation-delay: 0.7s;">
                <div class="inner">
                    <h3>{{ $totalAppointments > 0 ? round(($completedAppointments / $totalAppointments) * 100, 1) : 0 }}%</h3>
                    <p>Completion Rate</p>
                </div>
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar Container -->
    <div class="container-fluid px-0">
        <div class="row">
            <div class="col-sm-12">
                <div class="card fade-in" style="animation-delay: 0.4s;">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-calendar-alt me-2"></i>
                            Appointment Calendar
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                            <button type="button" class="btn btn-tool" data-card-widget="maximize">
                                <i class="fas fa-expand"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="calendar"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Appointment Modal -->
    <form id="appointmentStatusForm" method="POST" action="{{ route('dashboard.update.status') }}"
        onsubmit="return confirm('Are you sure you want to update the booking status?')">

        @csrf
        <input type="hidden" name="appointment_id" id="modalAppointmentId">

        <div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-calendar-check me-2"></i>
                            Appointment Details
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">
                                        <i class="fas fa-user me-2"></i>Client:
                                    </label>
                                    <p class="form-control-static" id="modalAppointmentName">N/A</p>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">
                                        <i class="fas fa-envelope me-2"></i>Email:
                                    </label>
                                    <p class="form-control-static" id="modalEmail">N/A</p>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">
                                        <i class="fas fa-phone me-2"></i>Phone:
                                    </label>
                                    <p class="form-control-static" id="modalPhone">N/A</p>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">
                                        <i class="fas fa-user-tie me-2"></i>Staff:
                                    </label>
                                    <p class="form-control-static" id="modalStaff">N/A</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">
                                        <i class="fas fa-tag me-2"></i>Service:
                                    </label>
                                    <p class="form-control-static" id="modalService">N/A</p>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">
                                        <i class="fas fa-clock me-2"></i>Date & Time:
                                    </label>
                                    <p class="form-control-static" id="modalStartTime">N/A</p>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">
                                        <i class="fas fa-dollar-sign me-2"></i>Amount:
                                    </label>
                                    <p class="form-control-static" id="modalAmount">N/A</p>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">
                                        <i class="fas fa-sticky-note me-2"></i>Notes:
                                    </label>
                                    <p class="form-control-static" id="modalNotes">N/A</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">
                                        <i class="fas fa-info-circle me-2"></i>Current Status:
                                    </label>
                                    <div id="modalStatusBadge">N/A</div>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">
                                        <i class="fas fa-edit me-2"></i>Change Status:
                                    </label>
                                    <select name="status" class="form-control" id="modalStatusSelect">
                                        <option value="Pending payment">Pending payment</option>
                                        <option value="Processing">Processing</option>
                                        <option value="Confirmed">Confirmed</option>
                                        <option value="Cancelled">Cancelled</option>
                                        <option value="Completed">Completed</option>
                                        <option value="On Hold">On Hold</option>
                                        <option value="No Show">No Show</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Status
                        </button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

@stop

@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@3.10.2/dist/fullcalendar.min.css" />
    <style>
        #calendar {
            background-color: transparent;
            padding: 0;
            border-radius: 0;
            box-shadow: none;
        }

        .fc-toolbar h2 {
            font-size: 1.2em;
            font-weight: 600;
        }

        /* DAILY VIEW OPTIMIZATIONS */
        .fc-agendaDay-view .fc-time-grid-container {
            height: auto !important;
        }

        .fc-agendaDay-view .fc-event {
            margin: 1px 2px;
            border-radius: 8px;
        }

        .fc-agendaDay-view .fc-event.short-event {
            height: 30px;
            font-size: 0.85em;
            padding: 2px;
        }

        .fc-agendaDay-view .fc-event .fc-content {
            white-space: normal;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .fc-agendaDay-view .fc-time {
            width: 50px !important;
        }

        .fc-agendaDay-view .fc-time-grid {
            min-height: 600px !important;
        }

        .fc-agendaDay-view .fc-event.fc-short-event {
            height: 35px;
            font-size: 0.85em;
        }

        .fc-agendaDay-view .fc-time {
            width: 70px !important;
            padding: 0 10px;
        }

        .fc-agendaDay-view .fc-axis {
            width: 70px !important;
        }

        .fc-agendaDay-view .fc-content-skeleton {
            padding-bottom: 5px;
        }

        .fc-agendaDay-view .fc-slats tr {
            height: 40px;
        }

        .fc-event {
            opacity: 0.9;
            transition: all 0.3s ease;
            border-radius: 8px;
            border: none;
        }

        .fc-event:hover {
            opacity: 1;
            z-index: 1000 !important;
            transform: scale(1.02);
        }

        /* Enhanced form styling */
        .form-control-static {
            background: rgba(102, 126, 234, 0.05);
            padding: 0.75rem;
            border-radius: 8px;
            border-left: 3px solid #667eea;
            margin: 0;
            color: #1a1a1a !important;
            font-weight: 500 !important;
        }

        /* Enhanced small boxes */
        .small-box.bg-gradient-primary {
            background: var(--primary-gradient) !important;
        }

        .small-box.bg-gradient-success {
            background: var(--success-gradient) !important;
        }

        .small-box.bg-gradient-warning {
            background: var(--warning-gradient) !important;
        }

        .small-box.bg-gradient-info {
            background: var(--info-gradient) !important;
        }
    </style>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@3.10.2/dist/fullcalendar.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize calendar
            $('#calendar').fullCalendar({
                header: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'month,agendaDay'
                },
                defaultView: 'month',
                editable: false,
                slotDuration: '00:30:00',
                minTime: '06:00:00',
                maxTime: '22:00:00',
                events: @json($appointments ?? []),
                eventRender: function(event, element) {
                    element.tooltip({
                        title: event.description || 'No description',
                        placement: 'top',
                        trigger: 'hover',
                        container: 'body'
                    });
                },
                eventClick: function(calEvent, jsEvent, view) {
                    // Populate modal with event data
                    $('#modalAppointmentId').val(calEvent.id);
                    $('#modalAppointmentName').text(calEvent.title || 'N/A');
                    $('#modalService').text(calEvent.service || 'N/A');
                    $('#modalEmail').text(calEvent.email || 'N/A');
                    $('#modalPhone').text(calEvent.phone || 'N/A');
                    $('#modalStaff').text(calEvent.staff || 'N/A');
                    $('#modalStartTime').text(calEvent.start_time || 'N/A');
                    $('#modalAmount').text(calEvent.amount || 'N/A');
                    $('#modalNotes').text(calEvent.notes || 'N/A');
                    
                    // Set current status
                    var statusBadge = '<span class="badge badge-' + getStatusBadgeClass(calEvent.status) + '">' + calEvent.status + '</span>';
                    $('#modalStatusBadge').html(statusBadge);
                    
                    // Set current status in dropdown
                    $('#modalStatusSelect').val(calEvent.status);
                    
                    // Show modal
                    $('#appointmentModal').modal('show');
                }
            });

            // Function to get badge class based on status
            function getStatusBadgeClass(status) {
                switch(status) {
                    case 'Confirmed': return 'success';
                    case 'Pending payment': return 'warning';
                    case 'Processing': return 'info';
                    case 'Cancelled': return 'danger';
                    case 'Completed': return 'success';
                    case 'On Hold': return 'warning';
                    case 'No Show': return 'danger';
                    default: return 'secondary';
                }
            }

            // Add loading animation to form submission
            $('#appointmentStatusForm').on('submit', function() {
                $(this).find('button[type="submit"]').addClass('loading');
            });
        });
    </script>
@stop
