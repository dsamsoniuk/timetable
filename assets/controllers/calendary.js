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

    const calendarEl = document.getElementById('calendar')
    const urlTerms = calendarEl.getAttribute('data-url-terms') 
    const termsFormat = calendarEl.getAttribute('data-type') 
    const calendaryType = termsFormat === 'datetime' ? 'timeGridDay' : 'dayGridMonth' 
    const calendaryDate = calendarEl.getAttribute('data-date')

    function createCalendar(){

        function handleClick(date, event = null, type = null) {
            if (type === 'dayGridMonth') {
                let url = `/calendary/day?date=${date}`;
                window.location.href = url;
            }
        }

        return new Calendar(calendarEl, {
                locale: 'pl',
                buttonText: {
                    today: 'Dzisiaj',
                },
                height: 'auto',
                // width: 400,
                slotEventOverlap: false,   // events take full width
                // eventMaxStack: termsFormat === 'datetime' ? 3 : 8,   // fewer columns → wider events
                html: true,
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
                },
                initialDate: calendaryDate === '' ?  '2026-02-11' : calendaryDate,
                dateClick: function(info) {
                    handleClick(calendaryDate ? calendaryDate : info.dateStr, null, calendaryType);
                },
                eventClick: function(info) {
                    handleClick(calendaryDate ? calendaryDate : info.event.startStr, info.event, calendaryType);
                },
                events: function(fetchInfo, success, failure) {

                    const startDate = fetchInfo.start.toISOString().split('T')[0]; // YYYY-MM-DD

                    fetch(`${urlTerms}?startDate=${startDate}&format=${termsFormat}`)
                        .then(res => res.json())
                        .then(data => success(data))
                        .catch(err => failure(err));
                },
                eventContent: function(arg) {
                    return {
                    html: arg.event.title   // render HTML instead of text
                    };
                }
                // viewDidMount: function(info) {
                //     if (info.view.type === 'timeGridDay') {
                //         info.el.style.minHeight = '600px';
                //     }
                // }
            });
    }



    function init(){
        const calendar = createCalendar()
        calendar.render()
    }

    init();


})