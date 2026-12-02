import { useEffect, useState } from 'react';
import { apiRequest, csrfCookie } from './api.js';
import CampusMap from './CampusMap.jsx';

function emptyItem() {
    return {
        tipo_id: '',
        nome: '',
        descricao: '',
        status: '1',
        data_cadastro: new Date().toISOString().slice(0, 10),
        local_achado: '',
        latitude: '',
        longitude: '',
        nome_achador: '',
        funcao_achador: '',
        foto: null,
    };
}

function ItemsPage({ items, types, onItemsChanged }) {
    const [form, setForm] = useState(emptyItem);
    const [editingItem, setEditingItem] = useState(null);
    const [selectedStatus, setSelectedStatus] = useState('all');
    const [formVisible, setFormVisible] = useState(false);
    const [saving, setSaving] = useState(false);
    const [error, setError] = useState('');
    const [message, setMessage] = useState('');

    function selectMapLocation(location) {
        setForm((current) => ({
            ...current,
            latitude: location.latitude.toFixed(7),
            longitude: location.longitude.toFixed(7),
            local_achado: current.local_achado || 'Local marcado no mapa',
        }));
    }

    function clearMapLocation() {
        setForm((current) => ({ ...current, latitude: '', longitude: '' }));
    }

    useEffect(() => {
        if (!form.tipo_id && types.length) {
            setForm((current) => ({ ...current, tipo_id: String(types[0].id) }));
        }
    }, [form.tipo_id, types]);

    const visibleItems = selectedStatus === 'all'
        ? items
        : items.filter((item) => item.status === (selectedStatus === 'lost'));

    function updateField(event) {
        const { name, value, files } = event.target;
        setForm((current) => ({
            ...current,
            [name]: name === 'foto' ? files[0] || null : value,
        }));
    }

    function startCreate() {
        setEditingItem(null);
        setForm({ ...emptyItem(), tipo_id: types.length ? String(types[0].id) : '' });
        setError('');
        setMessage('');
        setFormVisible(true);
    }

    function startEdit(item) {
        setEditingItem(item);
        setForm({
            tipo_id: String(item.tipo_id),
            nome: item.nome || '',
            descricao: item.descricao || '',
            status: item.status ? '1' : '0',
            data_cadastro: item.data_cadastro,
            local_achado: item.local_achado || '',
            latitude: item.latitude == null ? '' : String(item.latitude),
            longitude: item.longitude == null ? '' : String(item.longitude),
            nome_achador: item.nome_achador || '',
            funcao_achador: item.funcao_achador || '',
            foto: null,
        });
        setError('');
        setMessage('');
        setFormVisible(true);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function cancelForm() {
        setFormVisible(false);
        setEditingItem(null);
        setForm(emptyItem());
        setError('');
    }

    async function saveItem(event) {
        event.preventDefault();
        setSaving(true);
        setError('');
        setMessage('');

        const body = new FormData();
        Object.entries(form).forEach(([key, value]) => {
            if (value !== null) {
                body.append(key, value);
            }
        });
        if (editingItem) {
            body.append('_method', 'PUT');
        }

        try {
            await csrfCookie();
            await apiRequest(
                editingItem ? `/api/v1/items/${editingItem.id}` : '/api/v1/items',
                { method: 'POST', body },
            );
            await onItemsChanged();
            const successMessage = editingItem ? 'Item atualizado.' : 'Item cadastrado.';
            cancelForm();
            setMessage(successMessage);
        } catch (requestError) {
            setError(requestError.message);
        } finally {
            setSaving(false);
        }
    }

    async function deleteItem(item) {
        if (!window.confirm(`Excluir o item "${item.nome || item.descricao || item.tipo}"?`)) {
            return;
        }

        setError('');
        setMessage('');

        try {
            await csrfCookie();
            await apiRequest(`/api/v1/items/${item.id}`, { method: 'DELETE' });
            await onItemsChanged();
            setMessage('Item excluído.');
        } catch (requestError) {
            setError(requestError.message);
        }
    }

    return (
        <section className="items-section management-section">
            <div className="section-heading">
                <div>
                    <p className="eyebrow">Gerenciamento</p>
                    <h2>Cadastrar, editar e excluir itens</h2>
                </div>
                <button className="primary-button" type="button" onClick={startCreate}>
                    Cadastrar item
                </button>
            </div>

            {message && <p className="success-message" role="status">{message}</p>}
            {error && <p className="error page-error" role="alert">{error}</p>}

            {formVisible && (
                <form className="panel item-form" onSubmit={saveItem}>
                    <div className="form-heading">
                        <h3>{editingItem ? 'Editar item' : 'Novo item'}</h3>
                        <button className="text-button" type="button" onClick={cancelForm}>Cancelar</button>
                    </div>

                    <div className="form-grid">
                        <label>
                            Tipo de item
                            <select name="tipo_id" value={form.tipo_id} onChange={updateField} required>
                                {types.map((type) => (
                                    <option key={type.id} value={type.id}>{type.nome}</option>
                                ))}
                            </select>
                        </label>
                        <label>
                            Status
                            <select name="status" value={form.status} onChange={updateField} required>
                                <option value="1">Perdido</option>
                                <option value="0">Achado / entregue</option>
                            </select>
                        </label>
                        <label>
                            Nome do item (opcional)
                            <input name="nome" value={form.nome} onChange={updateField} minLength="3" maxLength="100" />
                        </label>
                        <label>
                            Data do registro
                            <input name="data_cadastro" type="date" value={form.data_cadastro} onChange={updateField} required />
                        </label>
                        <label className="form-span">
                            Descrição
                            <textarea name="descricao" value={form.descricao} onChange={updateField} maxLength="500" rows="3" />
                        </label>
                        <label>
                            Local encontrado (ex.: biblioteca, bloco)
                            <input name="local_achado" value={form.local_achado} onChange={updateField} maxLength="100" required />
                        </label>
                        <label>
                            Nome de quem encontrou
                            <input name="nome_achador" value={form.nome_achador} onChange={updateField} maxLength="100" required />
                        </label>
                        <label>
                            Função de quem encontrou
                            <input name="funcao_achador" value={form.funcao_achador} onChange={updateField} maxLength="100" required />
                        </label>
                        <div className="form-span">
                            <p className="map-field-label">Marque o ponto no mapa (opcional)</p>
                            <CampusMap
                                selectedLocation={{
                                    latitude: form.latitude,
                                    longitude: form.longitude,
                                }}
                                onLocationSelect={selectMapLocation}
                            />
                            {form.latitude && form.longitude && (
                                <div className="map-selection">
                                    <span>
                                        Coordenadas: {form.latitude}, {form.longitude}
                                    </span>
                                    <button className="link-button" type="button" onClick={clearMapLocation}>
                                        Remover marcação
                                    </button>
                                </div>
                            )}
                        </div>
                        <label>
                            Foto (opcional, máximo 2 MB)
                            <input name="foto" type="file" accept="image/*" onChange={updateField} />
                        </label>
                    </div>

                    <div className="form-actions">
                        <button className="primary-button" type="submit" disabled={saving}>
                            {saving ? 'Salvando...' : editingItem ? 'Salvar alterações' : 'Salvar item'}
                        </button>
                        <button className="text-button" type="button" onClick={cancelForm}>Cancelar</button>
                    </div>
                </form>
            )}

            <div className="section-heading list-heading">
                <h3>Itens cadastrados</h3>
                <label className="filter">
                    <span className="sr-only">Filtrar itens</span>
                    <select value={selectedStatus} onChange={(event) => setSelectedStatus(event.target.value)}>
                        <option value="all">Todos</option>
                        <option value="lost">Perdidos</option>
                        <option value="found">Achados</option>
                    </select>
                </label>
            </div>

            {visibleItems.length ? (
                <div className="item-grid">
                    {visibleItems.map((item) => (
                        <article key={item.id} className="panel item-card">
                            {item.foto_url && <img className="item-photo" src={item.foto_url} alt={`Foto de ${item.nome || item.tipo}`} />}
                            <div className="item-card-heading">
                                <span className="item-type">{item.tipo}</span>
                                <span className={`badge ${item.status ? 'badge-lost' : 'badge-found'}`}>
                                    {item.status ? 'Perdido' : 'Achado'}
                                </span>
                            </div>
                            <h3>{item.nome || item.descricao || 'Item sem nome'}</h3>
                            <p>{item.descricao || 'Sem descrição.'}</p>
                            <dl>
                                <div><dt>Local</dt><dd>{item.local_achado}</dd></div>
                                <div><dt>Data</dt><dd>{item.data_cadastro}</dd></div>
                            </dl>
                            {item.latitude !== null && item.latitude !== undefined
                                && item.longitude !== null && item.longitude !== undefined ? (
                                    <a
                                        className="map-link"
                                        href={`https://www.openstreetmap.org/?mlat=${item.latitude}&mlon=${item.longitude}#map=18/${item.latitude}/${item.longitude}`}
                                        target="_blank"
                                        rel="noreferrer"
                                    >
                                        Ver local no mapa
                                    </a>
                                ) : (
                                    <p className="map-location-missing">Ponto exato não marcado no mapa.</p>
                                )}
                            <div className="item-actions">
                                <button className="text-button" type="button" onClick={() => startEdit(item)}>Editar</button>
                                <button className="danger-button" type="button" onClick={() => deleteItem(item)}>Excluir</button>
                            </div>
                        </article>
                    ))}
                </div>
            ) : (
                <p className="panel empty-state">Nenhum item encontrado para este filtro.</p>
            )}
        </section>
    );
}

export default ItemsPage;
