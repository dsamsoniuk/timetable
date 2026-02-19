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


    function handleClick(date, event = null, type = null) {
        // console.log('Data:', date);
        // if (event) {
        //     console.log('Event:', event.title);
        // }
        if (type === 'dayGridMonth') {
            let url = `/calendary/day?date=${date}`;
            window.location.href = url;
        }
    }

    function setColors(list){
        const colors = ["red", "blue", "green", "orange", "black", "grey"];

        list.forEach(item => {
            const randomColor = colors[Math.floor(Math.random() * colors.length)];
            item.color = randomColor;
        });
        return list
    }

    const calendarEl = document.getElementById('calendar')
    const calendaryType = calendarEl.getAttribute('data-type') === 'day' ? 'timeGridDay' : 'dayGridMonth' 
    const calendaryDate = calendarEl.getAttribute('data-date')

    function init(){
        const format = calendaryType === 'timeGridDay' ? 'datetime' : 'date'

        $.ajax({url: '/calendary/month', data: {format: format}})
        .done(function(res){
            // setColors(res)
            // console.log(setColors(res))
            const events = res

            const calendar = new Calendar(calendarEl, {
                locale: 'pl',
                buttonText: {
                    today: 'Dzisiaj',
                },
                allDayText: 'Cały dzień',
                customButtons: {
                    myLinkButton: {
                        text: 'Pokaż miesiąc',
                        click: function () {
                            window.location.href = '/calendary';
                        }
                    }
                },
                plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
                initialView: calendaryType,
                selectable: true,
                headerToolbar: {
                    left: 'myLinkButton',
                    right: 'prev,next today',
                    center: 'title',
                    // left: 'dayGridMonth,timeGridWeek,timeGridDay',
                    // right: 'dayGridMonth',
                },
                initialDate: calendaryDate === '' ?  '2026-02-11' : calendaryDate,
                dateClick: function(info) {
                    handleClick(calendaryDate ? calendaryDate : info.dateStr, null, calendaryType);
                },
                eventClick: function(info) {
                    handleClick(calendaryDate ? calendaryDate : info.event.startStr, info.event, calendaryType);
                },
                events: events
                // events: [
                //     { title: 'Jacek Placek', start: '2026-02-16T10:00:00', end: '2026-02-16T12:00:00' },
                //     { title: 'Pawel Placek', start: '2026-02-16T07:00:00', end: '2026-02-16T14:00:00', color:'orange' },
                //     { title: 'Pawel Placek', start: '2026-02-16T11:00:00', end: '2026-02-16T17:00:00', color:'green' },
                //     // { title: 'Jacek Placek', start: '2026-02-16'},
                //     // { title: 'Pawel Placek', start: '2026-02-16'},
                //     {
                //         title: 'Spotkanie',
                //         start: '2026-02-17',
                //         color:'orange' 
                //     },
                //     {
                //         title: 'Projekt deadline',
                //         start: '2026-02-20',
                //         end: '2026-02-22'
                //     }
                // ]
            });

            calendar.render()
        });
    }

    init();


})