<div class="row">

    <div class="col-lg-12">

        <div class="card shadow-sm">

            <div class="card-header">

                <h5 class="mb-0">
                    📅 Kalender Rapat
                </h5>

            </div>

            <div class="card-body">

                <div id="calendar"></div>

            </div>

        </div>

    </div>

</div>

<script>

    document.addEventListener('DOMContentLoaded', function () {
    
        var calendarEl = document.getElementById('calendar');
    
        var calendar = new FullCalendar.Calendar(calendarEl, {
    
            initialView: 'dayGridMonth',
    
            locale: 'id',
    
            height: 400,
    
            headerToolbar: {
    
                left: 'prev,next today',
    
                center: 'title',
    
                right: 'dayGridMonth,timeGridWeek,listWeek'
    
            },
    
            events: "{{ route('calendar.events') }}"
    
        });
    
        calendar.render();
    
    });
    
    </script>