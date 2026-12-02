import { useEffect, useState } from 'react';
import L from 'leaflet';
import { CircleMarker, MapContainer, Marker, Popup, TileLayer, useMapEvents } from 'react-leaflet';
import { apiRequest } from './api.js';
import 'leaflet/dist/leaflet.css';
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

const locationIcon = L.icon({
    iconRetinaUrl: markerIcon2x,
    iconUrl: markerIcon,
    shadowUrl: markerShadow,
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    popupAnchor: [1, -34],
    shadowSize: [41, 41],
});

function MapClickHandler({ onSelect }) {
    useMapEvents({
        click(event) {
            onSelect({
                latitude: event.latlng.lat,
                longitude: event.latlng.lng,
            });
        },
    });

    return null;
}

function CampusMap({ selectedLocation = null, onLocationSelect = null }) {
    const [campus, setCampus] = useState(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState('');

    useEffect(() => {
        let active = true;

        apiRequest('/api/v1/campus/location')
            .then((result) => {
                if (active) {
                    setCampus(result.data);
                }
            })
            .catch((requestError) => {
                if (active) {
                    setError(requestError.message);
                }
            })
            .finally(() => {
                if (active) {
                    setLoading(false);
                }
            });

        return () => {
            active = false;
        };
    }, []);

    if (loading) {
        return <p className="campus-map-message" role="status">Carregando mapa do campus...</p>;
    }

    if (error) {
        return <p className="campus-map-message error" role="alert">{error} Você ainda pode informar o local por texto.</p>;
    }

    const campusCenter = [campus.latitude, campus.longitude];
    const hasSelectedLocation = selectedLocation
        && selectedLocation.latitude !== ''
        && selectedLocation.longitude !== ''
        && Number.isFinite(Number(selectedLocation.latitude))
        && Number.isFinite(Number(selectedLocation.longitude));
    const selectedPosition = hasSelectedLocation
        ? [Number(selectedLocation.latitude), Number(selectedLocation.longitude)]
        : null;

    return (
        <div className="campus-map">
            <div className="campus-map-frame">
                <MapContainer center={campusCenter} zoom={17} scrollWheelZoom={false} className="campus-map-view">
                    <TileLayer
                        attribution='&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                        url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
                    />
                    <CircleMarker center={campusCenter} radius={8} pathOptions={{ color: '#2857c5' }}>
                        <Popup>IFPR - Campus Paranaguá</Popup>
                    </CircleMarker>
                    {onLocationSelect && selectedPosition && (
                        <Marker
                            position={selectedPosition}
                            icon={locationIcon}
                            draggable
                            eventHandlers={{
                                dragend(event) {
                                    const position = event.target.getLatLng();
                                    onLocationSelect({
                                        latitude: position.lat,
                                        longitude: position.lng,
                                    });
                                },
                            }}
                        >
                            <Popup>Local marcado para o item. Arraste para ajustar.</Popup>
                        </Marker>
                    )}
                    {onLocationSelect && <MapClickHandler onSelect={onLocationSelect} />}
                </MapContainer>
            </div>
            {onLocationSelect && (
                <p className="campus-map-hint">
                    {selectedPosition
                        ? 'Ponto marcado. Arraste o marcador ou clique no mapa para ajustar.'
                        : 'Ponto do item ainda não marcado. Clique no mapa para selecionar.'}
                </p>
            )}
            <a
                className="map-link"
                href={campus.osm_url}
                target="_blank"
                rel="noreferrer"
            >
                Ver IFPR no OpenStreetMap
            </a>
        </div>
    );
}

export default CampusMap;
