import React, { useEffect, useState } from 'react';
import { Helmet } from 'react-helmet-async';
import axios from 'axios';

export default function Pengumuman() {
    const [items, setItems] = useState([]);
    const [loading, setLoading] = useState(true);
    const [page, setPage] = useState(1);
    const [meta, setMeta] = useState(null);
    const [query, setQuery] = useState('');
    const [inputVal, setInputVal] = useState('');

    useEffect(() => {
        setLoading(true);
        axios.get('/api/v1/pengumuman', { params: { q: query, page } })
            .then(r => {
                setItems(r.data.data || []);
                setMeta(r.data);
            })
            .finally(() => setLoading(false));
    }, [query, page]);

    function handleSearch(e) {
        e.preventDefault();
        setPage(1);
        setQuery(inputVal);
    }

    return (
        <>
            <Helmet>
                <title>Pengumuman | SDN 103 Manado</title>
                <meta name="description" content="Pengumuman resmi dari SDN 103 Manado." />
            </Helmet>

            <section style={{ background: 'linear-gradient(135deg, #1e40af, #0ea5e9)', padding: '3rem 2rem', textAlign: 'center', color: 'white' }}>
                <h1 style={{ margin: '0 0 0.5rem', fontSize: '2rem', fontWeight: 800 }}>Pengumuman</h1>
                <p style={{ margin: 0, opacity: 0.85 }}>Informasi penting untuk seluruh warga sekolah</p>
            </section>

            <div className="section" style={{ maxWidth: '800px' }}>
                <form className="search-box" onSubmit={handleSearch}>
                    <input className="search-input" type="text" placeholder="Cari pengumuman..." value={inputVal} onChange={e => setInputVal(e.target.value)} />
                    <button className="search-btn" type="submit">Cari</button>
                </form>

                {loading ? (
                    <div className="loading">⏳ Memuat pengumuman...</div>
                ) : items.length > 0 ? (
                    <div>
                        {items.map(p => (
                            <div key={p.id} className="peng-item">
                                <p className="peng-title">{p.judul}</p>
                                <p className="peng-excerpt">{p.konten?.replace(/<[^>]*>/g, '')}</p>
                                <p className="peng-date">{p.created_at ? new Date(p.created_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' }) : ''}</p>
                            </div>
                        ))}
                    </div>
                ) : (
                    <div className="empty">Tidak ada pengumuman.</div>
                )}

                {meta && meta.last_page > 1 && (
                    <div className="pagination">
                        {Array.from({ length: meta.last_page }, (_, i) => i + 1).map(p => (
                            <button key={p} onClick={() => setPage(p)} className={`page-btn${page === p ? ' active' : ''}`}>{p}</button>
                        ))}
                    </div>
                )}
            </div>
        </>
    );
}
