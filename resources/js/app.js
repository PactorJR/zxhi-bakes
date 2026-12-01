import './bootstrap';
import { initBrochure } from './brochure';

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initBrochure);
} else {
    initBrochure();
}
