console.log('calendary')

import { Calendar } from '@fullcalendar/core'
import dayGridPlugin from '@fullcalendar/daygrid'

// Timeline jest juz platny w premium
import resourceTimelinePlugin from '@fullcalendar/resource-timeline';

document.addEventListener('DOMContentLoaded', function() {

    const calendarEl = document.getElementById('calendar')
    const calendar = new Calendar(calendarEl, {
        plugins: [dayGridPlugin],
        headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        events: [
        {
        title: 'Spotkanie',
        start: '2026-02-18'
        },
        {
        title: 'Projekt deadline',
        start: '2026-02-20',
        end: '2026-02-22'
        }
    ]
    })
    calendar.render()


})