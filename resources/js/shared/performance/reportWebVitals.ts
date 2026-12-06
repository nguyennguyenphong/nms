import {
    onCLS,
    onFCP,
    onINP,
    onLCP,
    onTTFB,
    type Metric,
} from 'web-vitals';

function report(metric: Metric) {
    const detail = {
        name: metric.name,
        value: metric.value,
        rating: metric.rating,
        id: metric.id,
    };

    window.dispatchEvent(new CustomEvent('nms:web-vital', { detail }));
}

export function reportWebVitals() {
    onCLS(report);
    onFCP(report);
    onINP(report);
    onLCP(report);
    onTTFB(report);
}
