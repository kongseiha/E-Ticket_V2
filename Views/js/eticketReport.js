// Assuming you have an input field with class "date-range"
$(".date-range").flatpickr({
    mode: "range", // Enable range selection
    dateFormat: "Y-m-d", // Date format you want to use

    onClose: function(selectedDates, dateStr, instance) {
        if (selectedDates.length == 2) {
            // Calculate new dates with +1 day
            let startDate = new Date(selectedDates[0].getTime() + 24 * 60 * 60 * 1000); // Add one day (24 hours * 60 minutes * 60 seconds * 1000 milliseconds)
            let endDate = new Date(selectedDates[1].getTime() + 24 * 60 * 60 * 1000); // Add one day (24 hours * 60 minutes * 60 seconds * 1000 milliseconds)

            // Format new dates to ISO string
            let startDateISO = startDate.toISOString().slice(0, 10); // Format start date as YYYY-MM-DD
            let endDateISO = endDate.toISOString().slice(0, 10); // Format end date as YYYY-MM-DD

            window.location  = 'index.php?route=reportEticket&startDate=' + startDateISO + '&endDate=' + endDateISO;

        }

    }
});

