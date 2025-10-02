
$('.dataTables').DataTable({
    "responsive": true,
    "language": {
        "sProcessing":"Processing ...",
        "sLengthMenu":"បង្ហាញ _MENU_ ទិន្នន័យ",
        "sZeroRecords":"No results found",
        "sEmptyTable":"គ្មានទិន្នន័យ.....!",
        "sInfo":"បង្ហាញ ទិន្នន័យ ចាប់ពី _START_ ទៅ  _END_ ដល់  ទិន្នន័យទាំងអស់មាន _TOTAL_",
        "sInfoEmpty":"បង្ហាញ ទិន្នន័យ ចាប់ពី 0 ទៅ 0 ដល់ ទិន្នន័យទាំងអស់មាន  0",
        "sInfoFiltered":"(filtering a total of _MAX_ records)",
        "sInfoPostFix":"",
        "sSearch":"ស្វែងរក :",
        "sUrl":"",
        "sInfoThousands":",",
        "sLoadingRecords":"Loading ...",
        "oPaginate": {
            // "sFirst":"First",
            // "sLast":"Last",
            "sNext":"ទៅមុខ",
            "sPrevious":"ត្រលប់"
        },
        "oAria": {
            "sSortAscending": ": Activate to sort the column in ascending order",
            "sSortDescending": ": Activate to sort the column in descending order"
        }
   
      
    }
    
  });

 
  $('.datepicker').flatpickr(

    {
        dateFormat: "d-m-Y",
    }
  );

  $('.time-picker').flatpickr({
    enableTime: true,
    noCalendar: true,
    dateFormat: 'h:i K'
});