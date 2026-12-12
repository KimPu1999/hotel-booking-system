import { createRoot } from 'react-dom/client';
import { CustomerApp } from '../../web/src/main';
import { AdminApp } from '../../admin/src/main';
import { isAdminPath } from './routing';
import './design-system/styles/tokens.css';

const isAdminRoute = isAdminPath(window.location.pathname);

const App = isAdminRoute ? AdminApp : CustomerApp;
createRoot(document.getElementById('root')!).render(<App />);
