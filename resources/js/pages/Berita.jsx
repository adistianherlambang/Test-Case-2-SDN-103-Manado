import React, { useEffect, useState } from 'react';
import { Helmet } from 'react-helmet-async';
import { Link } from 'react-router-dom';
import axios from 'axios';

export default function Berita() {
    const [berita, setBerita] = useState([]);
    const [loading, setLoading] = useState(true);
    const [query, setQuery] = useState('');
    const [inputVal, setInputVal] = useState('');
    const [page, setPage] = useState(1);
    const [meta, setMeta] = useState(null);

    useEffect(() => {
        setLoading(true);
        axios.get(`/api/v1/berita`, { params: { q: query, page } })
            .then(r => {
                setBerita(r.data.data || []);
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
                <title>Berita | SDN 103 Manado</title>
                <meta name="description" content="Berita dan informasi terbaru dari SDN 103 Manado." />
            </Helmet>

            <section style={{ background: 'linear-gradient(135deg, #1e40af, #0ea5e9)', padding: '3rem 2rem', textAlign: 'center', color: 'white' }}>
                <h1 style={{ margin: '0 0 0.5rem', fontSize: '2rem', fontWeight: 800 }}>Berita Sekolah</h1>
                <p style={{ margin: 0, opacity: 0.85 }}>Informasi dan kegiatan terkini dari SDN 103 Manado</p>
            </section>

            <div className="section">
                <form className="search-box" onSubmit={handleSearch}>
                    <input
                        className="search-input"
                        type="text"
                        placeholder="Cari berita..."
                        value={inputVal}
                        onChange={e => setInputVal(e.target.value)}
                    />
                    <button className="search-btn" type="submit">Cari</button>
                </form>

                {loading ? (
                    <div className="loading">⏳ Memuat berita...</div>
                ) : berita.length > 0 ? (
                    <div className="grid-3">
                        {berita.map(b => (
                            <div key={b.id} className="card">
                                <div className="card-img">📰</div>
                                <div className="card-body">
                                    <div className="card-date">
                                        {b.published_at ? new Date(b.published_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' }) : ''}
                                        {b.author && <span style={{ marginLeft: '0.5rem' }}>• {b.author.name}</span>}
                                    </div>
                                    <Link to={`/berita/${b.slug}`} className="card-title">{b.judul}</Link>
                                    <p className="card-excerpt">{b.konten?.replace(/<[^>]*>/g, '').slice(0, 120)}...</p>
                                </div>
                            </div>
                        ))}
                    </div>
                ) : (
                    <div className="empty">Tidak ada berita {query && `untuk "${query}"`}.</div>
                )}

                {/* Pagination */}
                {meta && meta.last_page > 1 && (
                    <div className="pagination">
                        {Array.from({ length: meta.last_page }, (_, i) => i + 1).map(p => (
                            <button
                                key={p}
                                onClick={() => setPage(p)}
                                className={`page-btn${page === p ? ' active' : ''}`}
                            >
                                {p}
                            </button>
                        ))}
                    </div>
                )}
            </div>
        </>
    );
}
