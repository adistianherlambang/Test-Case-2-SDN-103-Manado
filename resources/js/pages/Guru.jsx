import React, { useEffect, useState } from 'react';
import { Helmet } from 'react-helmet-async';
import axios from 'axios';

export default function Guru() {
    const [guru, setGuru] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        axios.get('/api/v1/guru')
            .then(r => setGuru(r.data.data || []))
            .finally(() => setLoading(false));
    }, []);

    return (
        <>
            <Helmet>
                <title>Daftar Guru | SDN 103 Manado</title>
                <meta name="description" content="Daftar tenaga pengajar SDN 103 Manado yang berpengalaman dan berdedikasi." />
            </Helmet>

            <section style={{ background: 'linear-gradient(135deg, #1e40af, #0ea5e9)', padding: '3rem 2rem', textAlign: 'center', color: 'white' }}>
                <h1 style={{ margin: '0 0 0.5rem', fontSize: '2rem', fontWeight: 800 }}>Daftar Guru</h1>
                <p style={{ margin: 0, opacity: 0.85 }}>Tenaga pengajar profesional SDN 103 Manado</p>
            </section>

            <div className="section">
                {loading ? (
                    <div className="loading">⏳ Memuat data guru...</div>
                ) : guru.length > 0 ? (
                    <div className="grid-4">
                        {guru.map(g => (
                            <div key={g.id} className="guru-card">
                                <div className="guru-avatar">
                                    {g.user?.name ? g.user.name.charAt(0).toUpperCase() : '👨'}
                                </div>
                                <div className="guru-name">{g.user?.name || 'Nama Guru'}</div>
                                <div className="guru-spec">{g.spesialisasi || 'Guru'}</div>
                                {g.nip && <div style={{ fontSize: '0.75rem', color: '#94a3b8', marginTop: '0.25rem' }}>NIP: {g.nip}</div>}
                            </div>
                        ))}
                    </div>
                ) : (
                    <div className="empty">Belum ada data guru.</div>
                )}
            </div>
        </>
    );
}
