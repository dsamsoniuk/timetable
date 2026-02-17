console.log('calendary')

import { Calendar } from '@fullcalendar/core'
import dayGridPlugin from '@fullcalendar/daygrid'
import timeGridPlugin from '@fullcalendar/timegrid'
import interactionPlugin from '@fullcalendar/interaction'; // for selectable
// Timeline jest juz platny w premium
// import resourceTimelinePlugin from '@fullcalendar/resource-timeline';
import $ from 'jquery';  // jQuery musi być tutaj


// Calendar
document.addEventListener('DOMContentLoaded', function() {

    function handleClick(date, event = null) {
        // console.log('Data:', date);
        // if (event) {
        //     console.log('Event:', event.title);
        // }
        let url = `/calendary?date=${date}&param1=wartosc1`;
        window.location.href = url;
    }

    const calendarEl = document.getElementById('calendar')
    const calendaryType = calendarEl.getAttribute('data-type') === 'day' ? 'timeGridDay' : 'dayGridMonth' 

    const calendar = new Calendar(calendarEl, {
        plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
        initialView: calendaryType,
        selectable: true,
        dateClick: function(info) {
            handleClick(info.dateStr);
        },
        eventClick: function(info) {
            handleClick(info.event.startStr, info.event);
        },
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay',
        },
        events: [
            { title: 'Jacek Placek', start: '2026-02-16T10:00:00', end: '2026-02-16T12:00:00' },
            { title: 'Pawel Placek', start: '2026-02-16T07:00:00', end: '2026-02-16T14:00:00', color:'orange' },
            { title: 'Pawel Placek', start: '2026-02-16T11:00:00', end: '2026-02-16T17:00:00', color:'green' },
            // { title: 'Jacek Placek', start: '2026-02-16'},
            // { title: 'Pawel Placek', start: '2026-02-16'},
            {
                title: 'Spotkanie',
                start: '2026-02-17',
                color:'orange' 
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