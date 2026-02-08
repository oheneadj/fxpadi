@props(['type' => 'line', 'data' => [], 'options' => [], 'height' => '300px'])

<div x-data="{
    chart: null,
    init() {
        if (!window.Chart) {
            setTimeout(() => this.init(), 50);
            return;
        }

        try {
            let data = JSON.parse(this.$el.dataset.chartData);
            let options = JSON.parse(this.$el.dataset.chartOptions);

            if (this.chart) {
                this.chart.destroy();
            }

            const ctx = this.$refs.canvas.getContext('2d');
            
            this.chart = new Chart(ctx, {
                type: '{{ $type }}',
                data: data,
                options: Object.assign({
                    responsive: true,
                    maintainAspectRatio: false
                }, options)
            });
        } catch (e) {
            console.error('Error initializing chart:', e);
        }
    }
}" x-init="init()" data-chart-data="{{ json_encode($data) }}" data-chart-options="{{ json_encode($options) }}"
    style="height: {{ $height }}; position: relative; width: 100%;">
    <canvas x-ref="canvas"></canvas>
</div>
