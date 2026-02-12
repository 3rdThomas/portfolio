# Thème Portfolio - vadothomas

Thème WordPress moderne avec Tailwind CSS v4.

## Installation

1. Installer les dépendances :
```bash
npm install
```

## Développement

### Compiler Tailwind CSS en mode watch (développement)
```bash
npm run dev
```

Cette commande compile automatiquement le CSS à chaque modification.

### Compiler pour la production
```bash
npm run build
```

Cette commande compile et minifie le CSS pour la production.

## Structure

- `assets/css/tailwind.css` - Fichier source Tailwind
- `assets/css/output.css` - Fichier CSS compilé (généré automatiquement)
- `tailwind.config.js` - Configuration Tailwind
- `postcss.config.js` - Configuration PostCSS

## Spécifications du design

- Largeur maximale du site : 1440px
- Padding horizontal : 80px (desktop), 40px (tablette), 20px (mobile)

## Utilisation de Tailwind

Vous pouvez maintenant utiliser les classes Tailwind directement dans vos fichiers PHP :

```php
<div class="max-w-site mx-auto px-site">
    <h1 class="text-4xl font-bold">Mon titre</h1>
</div>
```
