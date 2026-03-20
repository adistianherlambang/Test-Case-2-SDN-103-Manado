import React, { useEffect, useState } from 'react';
import { Helmet } from 'react-helmet-async';
import { useParams, Link } from 'react-router-dom';
import axios from 'axios';

export default function BeritaDetail() {
    const { slug } = useParams();
    const [berita, setBerita] = useState(null);
    const [loading, setLoading] = useState(true);
    const [notFound, setNotFound] = useState(false);

    useEffect(() => {
        axios.get(`/api/v1/berita/${slug}`)
            .then(r => setBerita(r.data))
            .catch(() => setNotFound(true))
            .finally(() => setLoading(false));
    }, [slug]);

    if (loading) return <div className="loading" style={{ padding: '8rem' }}>⏳ Memuat...</div>;
    if (notFound) return (
        <div className="empty" style={{ padding: '8rem' }}>
            <div style={{ fontSize: '3rem', marginBottom: '1rem' }}>📰</div>
            <p>Berita tidak ditemukan.</p>
            <Link to="/berita" style={{ color: '#1e40af', fontWeight: 600 }}>← Kembali ke Berita</Link>
        </div>
    );

    return (
        <>
            <Helmet>
                <title>{berita.judul} | SDN 103 Manado</title>
                <meta name="description" content={berita.konten?.replace(/<[^>]*>/g, '').slice(0, 160)} />
            </Helmet>

            <div style={{ maxWidth: '800px', margin: '3rem auto', padding: '0 2rem' }}>
                <Link to="/berita" style={{ color: '#64748b', fontSize: '0.875rem', textDecoration: 'none', marginBottom: '1.5rem', display: 'inline-block' }}>
                    ← Kembali ke Daftar Berita
                </Link>

                {berita.image && (
                    <img
                        src={`/storage/${berita.image}`}
                        alt={berita.judul}
                        style={{ width: '100%', borderRadius: '12px', marginBottom: '2rem', maxHeight: '400px', objectFit: 'cover' }}
                    />
                )}

                <div style={{ display: 'flex', gap: '0.75rem', marginBottom: '1rem', flexWrap: 'wrap' }}>
                    <span className="tag tag-blue">📰 Berita</span>
                    {berita.published_at && (
                        <span style={{ fontSize: '0.85rem', color: '#64748b' }}>
                            {new Date(berita.published_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' })}
                        </span>
                    )}
                    {berita.author && <span style={{ fontSize: '0.85rem', color: '#64748b' }}>✍️ {berita.author.name}</span>}
                </div>

                <h1 style={{ fontSize: '2rem', fontWeight: 800, color: '#0f172a', lineHeight: 1.3, margin: '0 0 1.5rem' }}>
                    {berita.judul}
                </h1>

                <div
                    style={{ fontSize: '1rem', lineHeight: '1.8', color: '#374151' }}
                    dangerouslySetInnerHTML={{ __html: berita.konten }}
                />
            </div>
        </>
    );
}
