$(document).ready(function () {
    var escapeText = $.fn.dataTable.render.text().display;

    var caseTypes = {
        1: 'New Cases',
        2: 'Follow-up Cases',
        3: 'Emergency Cases',
        4: 'Teleconsultation',
        5: 'Walk-in Consultation'
    };

    // Keyed by pcat (see LogbookController::PATIENT_TYPES)
    var patientTypes = {
        1: { label: 'Students',                        cls: 'bg-primary text-light' },
        2: { label: 'Faculty',                         cls: 'bg-success text-light' },
        3: { label: 'Administrative Personnel',        cls: 'bg-info text-light' },
        4: { label: 'Contractual/Job Order Personnel', cls: 'bg-warning text-dark' },
        5: { label: 'Visitors',                        cls: 'bg-secondary text-light' }
    };

    function logbookUrl() {
        return AppRoutes.logbookShow + '?' + $('#logbookFilterForm').serialize();
    }

    var dataTable = $('#logbookTable').DataTable({
        ajax: {
            url: logbookUrl(),
            type: 'GET'
        },
        destroy: true,
        info: true,
        responsive: true,
        lengthChange: true,
        searching: true,
        paging: true,
        order: [[2, 'desc'], [3, 'desc']], // newest date, then latest time
        columns: [
            { data: 'name', render: escapeText },
            {
                data: 'patient_type',
                render: function (data, type) {
                    var pt = patientTypes[data];
                    if (!pt) {
                        return 'N/A';
                    }
                    return type === 'display'
                        ? '<span class="badge ' + pt.cls + '">' + pt.label + '</span>'
                        : pt.label;
                }
            },
            {
                data: 'date',
                render: function (data, type) {
                    return (type === 'display' && data) ? moment(data).format('MMMM D, YYYY') : data;
                }
            },
            {
                data: 'time',
                render: function (data, type) {
                    return (type === 'display' && data) ? moment(data, 'HH:mm').format('hh:mm A') : data;
                }
            },
            {
                data: 'typeofconsultation',
                render: function (data, type, row) {
                    if (row.record === 'referral') {
                        var to = row.referto ? ' to ' + escapeText(row.referto) : '';
                        return '<span class="badge bg-warning text-dark">Referral</span>' + to;
                    }
                    return caseTypes[data] || 'N/A';
                }
            },
            { data: 'complaintname', defaultContent: '', render: escapeText },
            { data: 'treatment', defaultContent: '', render: escapeText },
            { data: 'medicinename', defaultContent: 'N/A', render: escapeText },
            { data: 'qty', defaultContent: '0' }
        ]
    });

    $('#logbookFilterForm').on('submit', function (e) {
        e.preventDefault();
        dataTable.ajax.url(logbookUrl()).load();
    });

    // PDF preview uses the same filters as the table
    $('#logbookPdfBtn').on('click', function () {
        $('#logbookPdfLoading').show();
        $('#logbookPdfIframe').attr('src', AppRoutes.logbookPdf + '?' + $('#logbookFilterForm').serialize());
        $('#logbookPdfModal').modal('show');
    });

    $('#logbookPdfIframe').on('load', function () {
        if (this.getAttribute('src') !== 'about:blank') {
            $('#logbookPdfLoading').hide();
        }
    });

    $('#logbookPdfModal').on('hidden.bs.modal', function () {
        $('#logbookPdfIframe').attr('src', 'about:blank');
    });

    $('#logbookFilterReset').on('click', function () {
        $('#logbookFilterForm')[0].reset();
        dataTable.ajax.url(logbookUrl()).load();
    });
});
