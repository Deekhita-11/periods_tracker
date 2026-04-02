<?php

session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Period Tracker | Period Care Tracker</title>
    <link rel="stylesheet" href="./style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="tracker-page">

  
    <nav class="navbar navbar-dashboard">
        <div class="nav-logo">🌸 Period Care Tracker</div>
        <div class="nav-links">
            <a href="dashboard.php" class="btn btn-nav">Home</a>
            <a href="mood.php" class="btn btn-nav">Mood Test</a>
            <a href="logout.php" class="btn btn-nav">Logout</a>
        </div>
    </nav>

    
    <main class="calendar-main">

    
        <div class="calendar-controls">
            <div class="duration-bar">
                <label for="periodDays">Period Duration (days):</label>
                <input type="number" id="periodDays" min="1" max="10" value="5" class="duration-input">
            </div>
            <div class="month-nav">
                <button class="btn btn-month" id="prevMonth" onclick="changeMonth(-1)">&larr;</button>
                <h2 class="month-title" id="monthTitle"></h2>
                <button class="btn btn-month" id="nextMonth" onclick="changeMonth(1)">&rarr;</button>
            </div>
            <div class="calendar-actions-bar">
                <button class="btn btn-primary" id="saveBtn" onclick="savePeriod()" disabled>Save & Predict</button>
                <button class="btn btn-secondary" id="clearBtn" onclick="clearSelection()">Clear</button>
            </div>
        </div>

        
        <div class="calendar-container">
            <!-- Day-of-week headers -->
            <div class="calendar-header">
                <div class="cal-day-name">Sun</div>
                <div class="cal-day-name">Mon</div>
                <div class="cal-day-name">Tue</div>
                <div class="cal-day-name">Wed</div>
                <div class="cal-day-name">Thu</div>
                <div class="cal-day-name">Fri</div>
                <div class="cal-day-name">Sat</div>
            </div>
            
            <div class="calendar-grid" id="calendarGrid"></div>
        </div>

   
        <div class="prediction-panel hidden" id="predictionPanel">
            <div class="prediction-content">
                <div class="prediction-item">
                    <span class="prediction-label">🩸 Selected Period</span>
                    <span class="prediction-value" id="selectedRange">--</span>
                </div>
                <div class="prediction-divider"></div>
                <div class="prediction-item">
                    <span class="prediction-label">🔄 Duration</span>
                    <span class="prediction-value" id="selectedDuration">--</span>
                </div>
                <div class="prediction-divider"></div>
                <div class="prediction-item prediction-highlight">
                    <span class="prediction-label">📅 Next Predicted Period</span>
                    <span class="prediction-value" id="nextPredicted">--</span>
                </div>
            </div>
        </div>

        
        <div class="save-success hidden" id="saveSuccess">
            <div class="success-content">
                <span class="success-icon">&#10003;</span>
                <p>Period data saved successfully! Your next predicted period starts on <strong id="savedNextDate"></strong>.</p>
                <button class="btn btn-secondary" onclick="resetAll()">Track Another</button>
            </div>
        </div>

    </main>

    
    <script>
        
        var currentYear = new Date().getFullYear();
        var currentMonth = new Date().getMonth(); // 0-indexed (0=Jan, 11=Dec)
        var selectedStartDate = null;   // The date the user clicked
        var highlightedDates = [];      // Array of highlighted Date objects

      
        renderCalendar();

        function renderCalendar() {
            var grid = document.getElementById('calendarGrid');
            grid.innerHTML = '';

            
            var monthNames = ['January','February','March','April','May','June',
                              'July','August','September','October','November','December'];
            document.getElementById('monthTitle').textContent = monthNames[currentMonth] + ' ' + currentYear;

   
            var firstDay = new Date(currentYear, currentMonth, 1).getDay(); // 0=Sun
            var totalDays = new Date(currentYear, currentMonth + 1, 0).getDate();

        
            var today = new Date();
            today.setHours(0,0,0,0);

            
            for (var i = 0; i < firstDay; i++) {
                var emptyCell = document.createElement('div');
                emptyCell.className = 'cal-cell cal-empty';
                grid.appendChild(emptyCell);
            }

         
            for (var day = 1; day <= totalDays; day++) {
                var cell = document.createElement('div');
                cell.className = 'cal-cell';
                cell.textContent = day;

                var cellDate = new Date(currentYear, currentMonth, day);
                cellDate.setHours(0,0,0,0);

                if (cellDate.getTime() === today.getTime()) {
                    cell.classList.add('cal-today');
                }

                
                if (isDateHighlighted(cellDate)) {
                    cell.classList.add('cal-selected');
                    // Mark first and last day of selection
                    if (highlightedDates.length > 0) {
                        if (cellDate.getTime() === highlightedDates[0].getTime()) {
                            cell.classList.add('cal-start');
                        }
                        if (cellDate.getTime() === highlightedDates[highlightedDates.length - 1].getTime()) {
                            cell.classList.add('cal-end');
                        }
                    }
                }

                
                if (selectedStartDate) {
                    var nextPeriod = new Date(selectedStartDate);
                    nextPeriod.setDate(nextPeriod.getDate() + 28);
                    nextPeriod.setHours(0,0,0,0);
                    if (cellDate.getTime() === nextPeriod.getTime()) {
                        cell.classList.add('cal-predicted');
                    }
                }

                // Click handler
                (function(d) {
                    cell.addEventListener('click', function() {
                        selectDate(d);
                    });
                })(day);

                grid.appendChild(cell);
            }
        }

        
        function isDateHighlighted(date) {
            for (var i = 0; i < highlightedDates.length; i++) {
                if (highlightedDates[i].getTime() === date.getTime()) {
                    return true;
                }
            }
            return false;
        }

      
        function selectDate(day) {
            var duration = parseInt(document.getElementById('periodDays').value) || 5;
            selectedStartDate = new Date(currentYear, currentMonth, day);
            selectedStartDate.setHours(0,0,0,0);

            
            highlightedDates = [];
            for (var i = 0; i < duration; i++) {
                var d = new Date(selectedStartDate);
                d.setDate(d.getDate() + i);
                d.setHours(0,0,0,0);
                highlightedDates.push(d);
            }

       
            var nextPeriod = new Date(selectedStartDate);
            nextPeriod.setDate(nextPeriod.getDate() + 28);

       
            var options = { day: 'numeric', month: 'short', year: 'numeric' };
            var startStr = selectedStartDate.toLocaleDateString('en-GB', options);
            var endStr = highlightedDates[highlightedDates.length - 1].toLocaleDateString('en-GB', options);
            var nextStr = nextPeriod.toLocaleDateString('en-GB', options);

            document.getElementById('selectedRange').textContent = startStr + ' – ' + endStr;
            document.getElementById('selectedDuration').textContent = duration + ' days';
            document.getElementById('nextPredicted').textContent = nextStr;
            document.getElementById('predictionPanel').classList.remove('hidden');

            
            document.getElementById('saveBtn').disabled = false;

           
            document.getElementById('saveSuccess').classList.add('hidden');

      
            renderCalendar();
        }

    
        function changeMonth(delta) {
            currentMonth += delta;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            } else if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            renderCalendar();
        }

        
        function clearSelection() {
            selectedStartDate = null;
            highlightedDates = [];
            document.getElementById('predictionPanel').classList.add('hidden');
            document.getElementById('saveBtn').disabled = true;
            document.getElementById('saveSuccess').classList.add('hidden');
            renderCalendar();
        }

       
        function savePeriod() {
            if (!selectedStartDate) {
                alert('Please select a start date on the calendar.');
                return;
            }

            var duration = parseInt(document.getElementById('periodDays').value) || 5;

           
            var yyyy = selectedStartDate.getFullYear();
            var mm = String(selectedStartDate.getMonth() + 1).padStart(2, '0');
            var dd = String(selectedStartDate.getDate()).padStart(2, '0');
            var startDateStr = yyyy + '-' + mm + '-' + dd;

            var formData = new FormData();
            formData.append('duration', duration);
            formData.append('start_date', startDateStr);

            document.getElementById('saveBtn').textContent = 'Saving...';
            document.getElementById('saveBtn').disabled = true;

            fetch('save_period.php', {
                method: 'POST',
                body: formData
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.status === 'success') {
                    
                    var nextPeriod = new Date(selectedStartDate);
                    nextPeriod.setDate(nextPeriod.getDate() + 28);
                    var options = { day: 'numeric', month: 'short', year: 'numeric' };
                    document.getElementById('savedNextDate').textContent = nextPeriod.toLocaleDateString('en-GB', options);
                    document.getElementById('saveSuccess').classList.remove('hidden');
                    document.getElementById('saveBtn').textContent = 'Saved!';
                } else {
                    alert('Error: ' + data.message);
                    document.getElementById('saveBtn').textContent = 'Save & Predict';
                    document.getElementById('saveBtn').disabled = false;
                }
            })
            .catch(function(error) {
                console.error('Network error:', error);
                alert('Network error. Please try again.');
                document.getElementById('saveBtn').textContent = 'Save & Predict';
                document.getElementById('saveBtn').disabled = false;
            });
        }

        function resetAll() {
            clearSelection();
            document.getElementById('saveBtn').textContent = 'Save & Predict';
        }
    </script>

</body>
</html>
