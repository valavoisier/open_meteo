# Open Météo

Projet Symfony pour consulter la météo via l’API **Open‑Meteo**.
un service API public et gratuit, ne nécessitant aucune clé d’authentification.

## Versions

- **Symfony** : 7.4
- **PHP** : >= 8.2

## Documentation Open‑Meteo

- Documentation principale : https://open-meteo.com/en/docs
- Weather Forecast API : https://open-meteo.com/en/docs
- Geocoding API : https://open-meteo.com/en/docs/geocoding-api

## fonctionnement

Ce projet utilise l’API Open‑Meteo pour afficher la météo d’une ville.
Open‑Meteo ne permet pas de demander directement la météo d’une ville par son nom.
Elle fonctionne uniquement avec :

- une latitude

une longitude

### Il faut donc utiliser deux API :

- Geocoding API → convertir un nom de ville en coordonnées
Cette API sert à convertir un nom de ville en coordonnées GPS.
C’est la première étape obligatoire avant d’appeler l’API météo.
Endpoint : https://geocoding-api.open-meteo.com/v1/search
Paramètres utilisés dans ce projet:
name : Nom de la ville recherchée
count :	Nombre de résultats souhaités (ici : 1)
language :	Langue des résultats (ici : fr)


- Forecast API → récupérer la météo à partir des coordonnées GPS
Endpoint : https://api.open-meteo.com/v1/forecast
Paramètres utilisés dans ce projet:

latitude / longitude	Coordonnées obtenues via la Geocoding API (lat, lon)
current_weather=true	Météo actuelle (température, vent, code météo)
hourly=relativehumidity_2m,precipitation	Humidité et précipitations heure par heure
daily=sunrise,sunset	Lever et coucher du soleil
timezone=auto	Ajuste automatiquement l’heure locale
timeformat=unixtime	Renvoie les heures au format timestamp Unix (secondes)