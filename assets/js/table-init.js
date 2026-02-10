function initStandardDataTable(selector, sortColumnIndex = 0, sortDirection = 'asc') {
  const table = $(selector);

  if ($.fn.DataTable.isDataTable(table)) {
    table.DataTable().clear().destroy();
  }

const dt = table.DataTable({
  pageLength: 10,
  ordering: true,
  searching: true,
  info: false,
  lengthChange: false,
  autoWidth: false, 
  responsive: true, 
  order: [[sortColumnIndex, sortDirection]],
  initComplete: function () {
    this.api().columns().every(function () {
      const column = this;
      const input = $(column.footer()).find('input, select');

      input.on('keyup change', function () {
        const val = $.fn.dataTable.util.escapeRegex($(this).val());
        column.search(val ? val : '', true, false).draw();
      });
    });
  }
});

}
