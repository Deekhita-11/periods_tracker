const calendar = document.getElementById("calendar");
const yearTitle = document.getElementById("year");

const year = new Date().getFullYear();
yearTitle.innerText = year;

const months = [
    "January","February","March","April","May","June",
    "July","August","September","October","November","December"
];

function createYearCalendar() {

    months.forEach((month, monthIndex) => {

        const monthDiv = document.createElement("div");
        monthDiv.classList.add("month");

        const title = document.createElement("h2");
        title.innerText = month;

        const weekdays = document.createElement("div");
        weekdays.classList.add("weekdays");

        ["Sun","Mon","Tue","Wed","Thu","Fri","Sat"].forEach(day => {
            const d = document.createElement("div");
            d.innerText = day;
            weekdays.appendChild(d);
        });

        const daysDiv = document.createElement("div");
        daysDiv.classList.add("days");

        const firstDay = new Date(year, monthIndex, 1).getDay();
        const totalDays = new Date(year, monthIndex + 1, 0).getDate();

        // Empty slots
        for (let i = 0; i < firstDay; i++) {
            daysDiv.appendChild(document.createElement("div"));
        }

        // Dates
        for (let day = 1; day <= totalDays; day++) {

            const dayDiv = document.createElement("div");
            dayDiv.innerText = day;

            const today = new Date();
            if (
                day === today.getDate() &&
                monthIndex === today.getMonth() &&
                year === today.getFullYear()
            ) {
                dayDiv.classList.add("today");
            }

            // Click → mark period
            dayDiv.addEventListener("click", () => {
                dayDiv.classList.toggle("period");
            });

            daysDiv.appendChild(dayDiv);
        }

        monthDiv.appendChild(title);
        monthDiv.appendChild(weekdays);
        monthDiv.appendChild(daysDiv);

        calendar.appendChild(monthDiv);
    });
}

createYearCalendar();
