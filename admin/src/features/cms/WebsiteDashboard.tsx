import {useEffect, useState} from 'react';
import {Link} from 'react-router-dom';
import './websiteDashboard.css';

const api = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api/v1';

async function read(path: string) {
  const response = await fetch(api + path, {credentials: 'include', headers: {Accept: 'application/json'}});
  const body = await response.json().catch(() => ({}));
  if (!response.ok || body.success === false) throw new Error(body.message || 'Website data is unavailable.');
  return body.data;
}

export function WebsiteDashboard() {
  const [state, setState] = useState<{loading: boolean; data: any; error: string}>({loading: true, data: null, error: ''});
  useEffect(() => {
    let active = true;
    Promise.all([read('/admin/dashboard'), read('/admin/system/overview')])
      .then(([dashboard, system]) => { if (active) setState({loading: false, data: {dashboard, system}, error: ''}); })
      .catch((error: Error) => { if (active) setState({loading: false, data: null, error: error.message}); });
    return () => { active = false; };
  }, []);
  const d = state.data?.dashboard;
  const metrics = d ? [['Published hotels', d.hotels], ['Organizations', d.organizations], ['Customers', d.customers], ['Reservations', d.reservations], ['Pending approvals', d.pending_approvals]] : [];
  return <section className="content animate-in">
    <div className="crumb">Website / Control Center</div>
    <div className="hero"><div><p className="eyebrow">LUXORA WEBSITE CONTROL CENTER</p><h2>Website management</h2><p>Manage authorized website content through the existing administrator workspace.</p><span className="demo-note">{state.loading ? 'Loading workspace data…' : state.error || 'Live workspace data'}</span></div><div className="hero-art" aria-label="LUXORA website artwork"/></div>
    {state.error && <div className="state form-error" role="alert">{state.error}</div>}
    <div className="metric-grid">{metrics.map(([name, value]) => <div className="card metric" key={name}><span>{name}</span><strong>{value ?? 'Unavailable'}</strong><small>{d ? 'Database-backed workspace metric' : 'Not verified'}</small></div>)}</div>
    <div className="section-title"><h3>Website actions</h3></div>
    <div className="cms-actions"><Link className="card cms-action" to="/content/home"><strong>Edit homepage</strong><span>Open the authorized homepage content workspace.</span></Link><Link className="card cms-action" to="/content/banners"><strong>Manage banners</strong><span>Open the existing banner content workspace.</span></Link><Link className="card cms-action" to="/content/media"><strong>Media library</strong><span>Open the existing media workspace.</span></Link><Link className="card cms-action" to="/settings"><strong>Website settings</strong><span>Open authorized system settings.</span></Link></div>
    <div className="section-title"><h3>Publication status</h3></div>
    <div className="cards"><div className="card"><span>Published configuration</span><strong>Not available</strong><small>No CMS publication API was found in the inspected backend.</small></div><div className="card"><span>Preview and versions</span><strong>Not available</strong><small>Draft/version records are not fabricated without verified database tables.</small></div><div className="card"><span>Infrastructure</span><strong>{state.data?.system?.overall || 'Not verified'}</strong><small>System health is read from the existing monitoring endpoint.</small></div></div>
  </section>;
}
