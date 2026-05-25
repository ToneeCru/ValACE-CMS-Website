document.addEventListener('scroll', function() {
    const toTopButton = document.querySelector('#to-top');
    if (window.scrollY > 100) {
        toTopButton.classList.add('show');
    } else {
        toTopButton.classList.remove('show');
    }
});

const labels = document.querySelectorAll(".accordion_label");

labels.forEach((q) => {
    q.addEventListener("click", () => {
        const contents = q.nextElementSibling;
        document.querySelectorAll(".accordion_content").forEach((content => {
            if(content !== contents) content.style.maxHeight = null;
        }));
        if (contents.style.maxHeight){
            contents.style.maxHeight = null;
        } else {
            contents.style.maxHeight = contents.scrollHeight + "px";
        }
    });
});
     
function scrollingLeft() {
    document.getElementById("scrollable").scrollBy({
        left: -500,
        behavior: "smooth"
    });
}

function scrollingRight() {
    document.getElementById("scrollable").scrollBy({
        left: 500,
        behavior: "smooth"
    });
}

const events = {};
let selectedDate = "";

const monthSelect = document.getElementById("monthSelect");
const yearSelect = document.getElementById("yearSelect");
const calendarGrid = document.getElementById("calendarGrid");

const today = new Date();
const todayStr = `${today.getFullYear()}-${String(today.getMonth()+1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;

const months = [
  "January", "February", "March", "April", "May", "June",
  "July", "August", "September", "October", "November", "December"
];

function changeMonth(offset) {
    let month = parseInt(monthSelect.value);
    let year = parseInt(yearSelect.value);
  
    month += offset;
    if (month < 0) {
      month = 11;
      year--;
    } else if (month > 11) {
      month = 0;
      year++;
    }
  
    monthSelect.value = month;
    yearSelect.value = year;
    generateCalendar(year, month);
}

function populateMonthYearSelectors() {
    months.forEach((month, index) => {
        const option = document.createElement("option");
        option.value = index;
        option.textContent = month;
        monthSelect.appendChild(option);
    });

    const currentYear = new Date().getFullYear();
    for (let y = currentYear - 5; y <= currentYear + 5; y++) {
        const option = document.createElement("option");
        option.value = y;
        option.textContent = y;
        yearSelect.appendChild(option);
    }

    monthSelect.value = today.getMonth();
    yearSelect.value = today.getFullYear();
}

function generateCalendar(year, month) {
    calendarGrid.innerHTML = "";

    const date = new Date(year, month, 1);
    const firstDayIndex = date.getDay();
    const prevMonth = month === 0 ? 11 : month - 1;
    const prevYear = month === 0 ? year - 1 : year;

    const daysInPrevMonth = new Date(prevYear, prevMonth + 1, 0).getDate();
    const daysInMonth = new Date(year, month + 1, 0).getDate();

    const daysOfWeek = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
    daysOfWeek.forEach(day => {
        const div = document.createElement("div");
        div.textContent = day;
        div.classList.add("header");
        calendarGrid.appendChild(div);
    });

    for (let i = firstDayIndex - 1; i >= 0; i--) {
        const div = document.createElement("div");
        div.textContent = daysInPrevMonth - i;
        div.classList.add("dimmed");
        calendarGrid.appendChild(div);
    }

    for (let day = 1; day <= daysInMonth; day++) {
        const div = document.createElement("div");
        const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        div.textContent = day;

        if (dateStr === todayStr) div.classList.add("today");
        if (dateStr === selectedDate) div.classList.add("selected");

        // Add click event listener to each day
        div.addEventListener("click", () => onDateClick(dateStr));
        calendarGrid.appendChild(div);
    }

    const totalCells = calendarGrid.children.length;
    const nextDays = 42 - totalCells;
    for (let i = 1; i <= nextDays; i++) {
        const div = document.createElement("div");
        div.textContent = i;
        div.classList.add("dimmed");
        calendarGrid.appendChild(div);
    }
}

function selectDate(year, month, day) {
    const mm = String(month + 1).padStart(2, '0');
    const dd = String(day).padStart(2, '0');
    selectedDate = `${year}-${mm}-${dd}`;
    document.getElementById("selectedDateLabel").textContent = `Events on ${selectedDate}`;
    document.getElementById("addEventForm").style.display = "block";
    generateCalendar(year, month);
    showEvents();
}

function showEvents() {
    const container = document.getElementById("eventTableContainer");
    const eventList = events[selectedDate];

    if (eventList && eventList.length > 0) {
        let table = `<table>
                    <tr><th>Title</th><th>Time</th></tr>`;
        eventList.forEach(event => {
        table += `<tr><td>${event.title}</td><td>${event.time}</td></tr>`;
        });
        table += `</table>`;
        container.innerHTML = table;
    } else {
        container.innerHTML = "<p>No events for this date.</p>";
    }
}

monthSelect.onchange = () => {
    generateCalendar(parseInt(yearSelect.value), parseInt(monthSelect.value));
};

yearSelect.onchange = () => {
    generateCalendar(parseInt(yearSelect.value), parseInt(monthSelect.value));
};

document.addEventListener('DOMContentLoaded', () => {
    populateMonthYearSelectors();
    const year = today.getFullYear();
    const month = today.getMonth();
    const day = today.getDate();

    selectedDate = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    monthSelect.value = month;
    yearSelect.value = year;

    document.getElementById("selectedDateLabel").textContent = `Events on ${selectedDate}`;
    document.getElementById("addEventForm").style.display = "block";

    generateCalendar(year, month);
    showEvents();
});

function onDateClick(date) {
    console.log("Date clicked:", date); // Debug log
    document.getElementById("modalDate").textContent = formatDate(date);
    
    fetch(`index.php?date=${date}`)
        .then(res => res.json())
        .then(events => {
            console.log("Events received:", events); // Debug log
            const container = document.getElementById("modalEventList");
            container.innerHTML = "";

            if (events.length === 0) {
                container.innerHTML = "<p>No events on this day.</p>";
            } else {
                events.forEach(event => {
                    container.innerHTML += `
                        <div class="event-item">
                            <div class="event-poster">
                                <img src="${event.vc_event_poster}" alt="${event.vc_event_name}">
                            </div>
                            <div class="event-details">
                                <h4>${event.vc_event_name}</h4>
                                <p>${formatTime(event.vc_event_start_time)} - ${formatTime(event.vc_event_end_time)}</p>
                            </div> 
                        </div>
                        <hr/>
                    `;
                });
            }

            document.getElementById("eventModal").style.display = "block";
        })
        .catch(error => {
            console.error('Error fetching events:', error);
            document.getElementById("modalEventList").innerHTML = "<p>Error loading events. Please try again.</p>";
        });
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    });
}

function formatTime(timeString) {
    return new Date(`2000-01-01T${timeString}`).toLocaleTimeString('en-US', {
        hour: 'numeric',
        minute: '2-digit',
        hour12: true
    });
}

function closeModal() {
    document.getElementById("eventModal").style.display = "none";
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById("eventModal");
    if (event.target === modal) {
        modal.style.display = "none";
    }
}
