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

    var emptyMessage = 'Choose filters and click Search to load data';

    // Filters of the last search; the PDF preview uses these so it matches the table
    var lastQuery = null;

    // Starts empty: nothing is fetched until the user searches
    var dataTable = $('#logbookTable').DataTable({
        data: [],
        language: { emptyTable: emptyMessage },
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

    function setEmptyMessage(text) {
        dataTable.settings()[0].oLanguage.sEmptyTable = text;
    }

    function clearTable(message) {
        setEmptyMessage(message);
        dataTable.clear().draw();
    }

    var $searchBtn = $('#logbookFilterForm [type="submit"]');
    var $pdfBtn = $('#logbookPdfBtn');

    $('#logbookFilterForm').on('submit', function (e) {
        e.preventDefault();

        var query = $(this).serialize();
        $searchBtn.prop('disabled', true);
        clearTable('Loading...');

        $.getJSON(AppRoutes.logbookShow + '?' + query)
            .done(function (response) {
                lastQuery = query;
                setEmptyMessage('No records found');
                dataTable.clear().rows.add(response.data || []).draw();
                $pdfBtn.prop('disabled', false).removeAttr('title');
            })
            .fail(function () {
                clearTable('Failed to load data. Please try again.');
                if (window.toastr) {
                    toastr.error('Failed to load logbook data.');
                }
            })
            .always(function () {
                $searchBtn.prop('disabled', false);
            });
    });

    // PDF preview uses the filters of the last search, so it matches the table
    $pdfBtn.on('click', function () {
        if (lastQuery === null) {
            return;
        }
        $('#logbookPdfLoading').show();
        $('#logbookPdfIframe').attr('src', AppRoutes.logbookPdf + '?' + lastQuery);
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
        lastQuery = null;
        $pdfBtn.prop('disabled', true).attr('title', 'Search first to preview the PDF');
        clearTable(emptyMessage);
    });
});
