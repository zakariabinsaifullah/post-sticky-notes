import { registerPlugin } from '@wordpress/plugins';
import Sidebar from './components/Sidebar';
import './index.css';

registerPlugin('post-sticky-notes', {
    render: Sidebar,
    icon: 'sticky',
});
