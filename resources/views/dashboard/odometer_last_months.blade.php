@php
    $userodometerlocale = app()->getLocale(); // Laravel locale: 'en' or 'ro'
@endphp

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
    // We change the format from yyyy-mm to July, 2000 based on user language locale
    const odometerlocale = '{{ $userodometerlocale }}'; // Laravel provides this

    // Decide odometer by locale
    const unit = odometerlocale === 'en' ? 'miles' : 'km';

    // Create odometer formatter
    const formatterOdometer = new Intl.NumberFormat(odometerlocale, {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });

    const rawOdometerLabels = @json($odometerlastsixmonths->pluck('month')); // ["2025-03", "2025-04", ...]
    const odometerData = @json($odometerlastsixmonths->pluck('carodometer'));

    // We change the format from yyyy-mm to July, 2000 based on user language locale
    function formatMonthLabel(ym, odometerlocale) {
        const [year, month] = ym.split('-');
        const date = new Date(year, month - 1); // JS month is 0-indexed
        return new Intl.DateTimeFormat(odometerlocale, {
            year: 'numeric',
            month: 'long'
        }).format(date);
    }

    const formattedOdometerLabels = rawOdometerLabels.map(label => formatMonthLabel(label, odometerlocale));

    var ctxOdometerPngOdometer = document.getElementById('odometerChart').getContext('2d');

    var odometerChart = new Chart(ctxOdometerPngOdometer, {
        type: 'line',
        data: {
            labels: formattedOdometerLabels,
            datasets: [{
                label: '{{ __("general.Car_Odometer") }}',
                data: odometerData,
                backgroundColor: 'rgba(154, 162, 235, 0.6)',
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
                        callback: function(value) {
                            return `${formatterOdometer.format(value)} ${unit}`;
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `${formatterOdometer.format(context.raw)} ${unit}`;
                        }
                    }
                },
                legend: {
                    display: false
                }
            }
        }
    });

    // Here we avoid the dark background sent by convas
    document.getElementById('downloadOdometerPngChart')?.addEventListener('click', function () {
        const chartOdometerCanvas = odometerChart.canvas;
        const chartOdometerWidth = chartOdometerCanvas.width;
        const chartOdometerHeight = chartOdometerCanvas.height;

        const odometerPaddingTop = 40; // Space for the title
        const exportOdometerCanvas = document.createElement('canvas');
        exportOdometerCanvas.width = chartOdometerWidth;
        exportOdometerCanvas.height = chartOdometerHeight + odometerPaddingTop;

        const ctxOdometerPng = exportOdometerCanvas.getContext('2d');

        // Create a copy of the current image
        const originalOdometer = ctxOdometerPng.getImageData(0, 0, chartOdometerCanvas.width, chartOdometerCanvas.height);

        // Fill white background
        ctxOdometerPng.fillStyle = '#ffffff';
        ctxOdometerPng.fillRect(0, 0, exportOdometerCanvas.width, exportOdometerCanvas.height);

        // Add title text
        ctxOdometerPng.fillStyle = '#000000';
        ctxOdometerPng.font = '16px Arial';
        ctxOdometerPng.textAlign = 'left';
        ctxOdometerPng.fillText('{{ __("general.Odometer_Last_Six_Months") }}', 10, 25); // Top title

        // Draw original chart below the title
        ctxOdometerPng.drawImage(chartOdometerCanvas, 0, odometerPaddingTop);

        // Export to PNG
        const link = document.createElement('a');
        link.download = 'odometer_chart_' + odometerlocale + '.png';
        link.href = exportOdometerCanvas.toDataURL('image/png');
        link.click();

        // Restore original canvas (optional but clean)
        ctxOdometerPng.putImageData(originalOdometer, 0, 0);
    });

    // PDF Export
    document.getElementById('downloadOdometerPdfChart').addEventListener('click', () => {
        const jsPDF = window.jspdf.jsPDF;
        const pdf = new jsPDF({ orientation: 'landscape', unit: 'pt', format: 'a4' });

        const title = '{{ __("general.Odometer_Last_Six_Months") }}';
        // const currency = odometerlocale === 'en' ? 'EUR' : 'RON';
        const firstMonth = formattedOdometerLabels[0];
        const lastMonth = formattedOdometerLabels[formattedOdometerLabels.length - 1];
        const dateRangeText = `${firstMonth} - ${lastMonth}`;

        pdf.setFontSize(14);
        pdf.text(title, 40, 40);

        pdf.setFontSize(12);
        pdf.text(dateRangeText, 40, 65);
        // pdf.text(`{{ __("general.Currency") }}: ${currency}`, 40, 85);

        const imgData = odometerChart.toBase64Image();
        const imgProps = pdf.getImageProperties(imgData);
        const pdfWidth = pdf.internal.pageSize.getWidth() - 80;
        const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

        pdf.addImage(imgData, 'PNG', 40, 100, pdfWidth, pdfHeight);
        // pdf.save(`odometer_chart_${odometerlocale}.pdf`);

        // Instead of save(), get Blob:
        const pdfBlob = pdf.output('blob');

        // Example: open PDF in new tab
        const blobUrl = URL.createObjectURL(pdfBlob);
        window.open(blobUrl);
    });
</script>
