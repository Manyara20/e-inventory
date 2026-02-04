<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const data = @json($data);
    console.log('Data:', data);

    if (data.length === 0) {
        console.error('No data available for the chart.');
    }

    const categories = [...new Set(data.map(item => item.category))];
    const models = [...new Set(data.map(item => item.model))];

    const chartData = {
        labels: models,
        datasets: categories.map(category => ({
            label: category,
            data: models.map(model => {
                const item = data.find(d => d.category === category && d.model === model);
                return item ? item.count : 0;
            }),
            backgroundColor: getRandomColor(),
            borderColor: getRandomColor(),
            borderWidth: 1
        }))
    };

    const ctx = document.getElementById('productChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: chartData,
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, title: { display: true, text: 'Product Count' } },
                x: { title: { display: true, text: 'Models' } }
            }
        }
    });

    function getRandomColor() {
        return '#' + Math.floor(Math.random() * 16777215).toString(16);
    }

    if (data.length > 0) {
        document.getElementById('productChart').classList.remove('d-none');
        document.getElementById('productChart').classList.add('d-block');
    } else {
        document.getElementById('productChart').classList.add('d-none');
    }
</script>

{{-- <script>
    // Data passed from PHP
    const data = @json($data);

    // Log the data structure to the console to ensure it's being passed correctly
    console.log('Data:', data);

    // Check if the data is correctly populated
    if (data.length === 0) {
        console.error('No data available for the chart.');
    }

    // Extract unique categories and models for chart labels and datasets
    const categories = [...new Set(data.map(item => item.category))];
    const models = [...new Set(data.map(item => item.model))];

    // Prepare data for the chart
    const chartData = {
        labels: models, // The models are the X-axis labels
        datasets: categories.map(category => {
            return {
                label: category, // Category as label
                data: models.map(model => {
                    // Find the count for each model-category pair
                    const item = data.find(d => d.category === category && d.model === model);
                    return item ? item.count : 0; // If no data, return 0
                }),
                backgroundColor: getRandomColor(), // Random color for each category
                borderColor: getRandomColor(), // Random border color
                borderWidth: 1 // Border width for bars
            };
        })
    };

    // Select the canvas element where the chart will be rendered
    const ctx = document.getElementById('productChart').getContext('2d');

    // Create the chart using the prepared data
    const myChart = new Chart(ctx, {
        type: 'bar', // Chart type: bar
        data: chartData, // Chart data
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true, // Start the Y-axis at zero
                    title: {
                        display: true,
                        text: 'Product Count', // Label for Y-axis
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Models', // Label for X-axis
                    }
                }
            }
        }
    });

    // Toggle chart visibility based on button click
    document.getElementById('toggleButton').addEventListener('click', function() {
        const chartElement = document.getElementById('productChart');
        if (chartElement.classList.contains('d-none')) {
            chartElement.classList.remove('d-none');
            chartElement.classList.add('d-block');
        } else {
            chartElement.classList.add('d-none');
            chartElement.classList.remove('d-block');
        }
    });

    // Function to generate random colors for chart bars
    function getRandomColor() {
        const letters = '0123456789ABCDEF';
        let color = '#';
        for (let i = 0; i < 6; i++) {
            color += letters[Math.floor(Math.random() * 16)];
        }
        return color;
    }

    // Automatically show or hide the chart based on the data length
    if (data.length > 0) {
        document.getElementById('productChart').classList.remove('d-none');
        document.getElementById('productChart').classList.add('d-block');
    } else {
        document.getElementById('productChart').classList.add('d-none');
    }
</script> --}}


{{-- <script>
    const data = @json($data);

    const categories = [...new Set(data.map(item => item.category))];
    const makes = [...new Set(data.map(item => item.make))];
    const models = [...new Set(data.map(item => item.model))];

    const counts = {
        labels: models,
        datasets: categories.map(category => {
            return {
                label: category,
                data: models.map(model => {
                    const item = data.find(d => d.category === category && d.model === model);
                    return item ? item.count : 0;
                }),
                backgroundColor: getRandomColor(), // Function to get random colors for each category
            };
        })
    };

    const ctx = document.getElementById('productChart').getContext('2d');
    const myChart = new Chart(ctx, {
        type: 'bar', // Change to 'line', 'pie', etc. as needed
        data: counts,
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    function getRandomColor() {
        const letters = '0123456789ABCDEF';
        let color = '#';
        for (let i = 0; i < 6; i++) {
            color += letters[Math.floor(Math.random() * 16)];
        }
        return color;
    }
</script> --}}