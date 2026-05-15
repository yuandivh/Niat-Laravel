import './bootstrap';

import Alpine from 'alpinejs';
import { liveSearch } from './live_search';

window.Alpine = Alpine;

Alpine.start();
liveSearch();
