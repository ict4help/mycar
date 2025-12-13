@php
    $userexpenseslocale = app()->getLocale(); // Laravel locale: 'en' or 'ro'
    $currencySymbolDefaultCar = $currencySymbol; // '$' or '€'...
@endphp

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
    const expenseslocale = '{{ $userexpenseslocale }}'; 
    const currencySymbol = '{{ $currencySymbolDefaultCar }}'; // NEW: Symbol from DB

    /* ---------------------------------------------------------
       OLD: Full currency formatter using EUR/RON
    --------------------------------------------------------- */
    /*
    const formatterExpenses = new Intl.NumberFormat(expenseslocale, {
        style: 'currency',
        currency: expenseslocale === 'en' ? 'EUR' : 'RON',
        minimumFractionDigits: 2
    });
    */

    /* ---------------------------------------------------------
       NEW: Number-only formatter (no currency)
    --------------------------------------------------------- */
    const numberFormatter = new Intl.NumberFormat(expenseslocale, {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    /* ---------------------------------------------------------
       NEW: Function to prepend your DB symbol
    --------------------------------------------------------- */
    function formatExpense(value) {
        return currencySymbol + ' ' + numberFormatter.format(value);
    }

    const rawExpensesLabels = @json($expenseslastsixmonths->pluck('month'));
    const expensesData = @json($expenseslastsixmonths->pluck('expensescost'));

    // Format yyyy-mm → Month YYYY
    function formatMonthLabel(ym, locale) {
        const [year, month] = ym.split('-');
        const date = new Date(year, month - 1);
        return new Intl.DateTimeFormat(locale, {
            year: 'numeric',
            month: 'long'
        }).format(date);
    }

    const formattedExpenseLabels = rawExpensesLabels.map(label => formatMonthLabel(label, expenseslocale));

    var ctxExpensesPngExpenses = document.getElementById('expensesChart').getContext('2d');

    var expensesChart = new Chart(ctxExpensesPngExpenses, {
        type: 'bar',
        data: {
            labels: formattedExpenseLabels,
            datasets: [{
                label: '{{ __("general.Expenses") }}',
                data: expensesData,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(255, 159, 64, 0.2)',
                    'rgba(255, 205, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(153, 102, 255, 0.2)',
                    'rgba(201, 203, 207, 0.2)'
                ],
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        /* ----------------------------------------------
                           OLD:
                           return formatterExpenses.format(value);
                        ---------------------------------------------- */
                        // callback: value => formatterExpenses.format(value),

                        /* ----------------------------------------------
                           NEW:
                           Use your own symbol: € 123.45 or lei 200.00
                        ---------------------------------------------- */
                        callback: value => formatExpense(value)
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        /* ----------------------------------------------
                           OLD:
                           return formatterExpenses.format(context.raw);
                        ---------------------------------------------- */
                        // label: context => formatterExpenses.format(context.raw),

                        /* ----------------------------------------------
                           NEW:
                        ---------------------------------------------- */
                        label: context => formatExpense(context.raw)
                    }
                },
                legend: { display: false }
            }
        }
    });

    // PNG Export
    document.getElementById('downloadExpensesPngChart')?.addEventListener('click', function () {
        const chartExpenseCanvas = expensesChart.canvas;
        const chartExpenseWidth = chartExpenseCanvas.width;
        const chartExpenseHeight = chartExpenseCanvas.height;

        const expensePaddingTop = 40;
        const exportExpenseCanvas = document.createElement('canvas');
        exportExpenseCanvas.width = chartExpenseWidth;
        exportExpenseCanvas.height = chartExpenseHeight + expensePaddingTop;

        const ctxExpensesPng = exportExpenseCanvas.getContext('2d');

        ctxExpensesPng.fillStyle = '#ffffff';
        ctxExpensesPng.fillRect(0, 0, exportExpenseCanvas.width, exportExpenseCanvas.height);

        ctxExpensesPng.fillStyle = '#000000';
        ctxExpensesPng.font = '16px Arial';
        ctxExpensesPng.textAlign = 'left';
        ctxExpensesPng.fillText('{{ __("general.Expenses_Last_Six_Months") }}', 10, 25);

        ctxExpensesPng.drawImage(chartExpenseCanvas, 0, expensePaddingTop);

        const link = document.createElement('a');
        link.download = 'expenses_chart_' + expenseslocale + '.png';
        link.href = exportExpenseCanvas.toDataURL('image/png');
        link.click();
    });

    // PDF Export
    document.getElementById('downloadExpensesPdfChart').addEventListener('click', () => {
        const jsPDF = window.jspdf.jsPDF;
        const pdf = new jsPDF({ orientation: 'landscape', unit: 'pt', format: 'a4' });

        const title = '{{ __("general.Expenses_Last_Six_Months") }}';
        const firstMonth = formattedExpenseLabels[0];
        const lastMonth = formattedExpenseLabels[formattedExpenseLabels.length - 1];
        const dateRangeText = `${firstMonth} - ${lastMonth}`;

        pdf.setFontSize(14);
        pdf.text(title, 40, 40);

        pdf.setFontSize(12);
        pdf.text(dateRangeText, 40, 65);

        const imgData = expensesChart.toBase64Image();
        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pdf.internal.pageSize.getWidth() - 80;
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

        pdf.addImage(imgData, 'PNG', 40, 100, pdfWidth, pdfHeight);

        const pdfBlob = pdf.output('blob');
        const blobUrl = URL.createObjectURL(pdfBlob);
        window.open(blobUrl);
    });
</script>
