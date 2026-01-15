# Simotion

**Scroll Animation Engine** - Transform any webpage into an interactive scroll-driven experience.

## Features

- **DOM Scanner**: Automatically detects all HTML elements on your page
- **Visual Editor**: Click to select elements, adjust properties with intuitive controls
- **Keyframe Timeline**: Create smooth animations tied to scroll position
- **External Config**: Your HTML stays intact - all animations stored in JSON
- **Zero Dependencies**: Single JS file, works with any website

## Quick Start

### 1. Add the script to your page

```html
<script src="https://cdn.simotion.dev/simotion.min.js"></script>
```

### 2. Initialize Simotion

```html
<div id="simotion-root"></div>
<script>
  Simotion.init({
    editMode: true  // Enable visual editor
  });
</script>
```

### 3. Start animating!

- Click **Scanner: ON** in the toolbar
- Hover over any element to highlight it
- Click to open the property editor
- Add keyframes and adjust properties
- Scroll to see your animations

## API

```javascript
// Initialize
Simotion.init({
  configUrl: '/my-animations.json',  // Load saved config
  editMode: false                     // Disable editor for production
});

// Toggle edit mode
Simotion.toggleEditMode();
Simotion.enableEditMode();
Simotion.disableEditMode();

// Configuration
Simotion.getConfig();        // Get current config
Simotion.setConfig(config);  // Set config programmatically
Simotion.saveConfig();       // Copy config to clipboard

// Utilities
Simotion.rescan();           // Re-scan DOM elements
Simotion.getScrollProgress(); // Get current scroll (0-1)
Simotion.destroy();          // Clean up Simotion
```

## Animation Properties

Each element can be animated with:

| Property | Description | Range |
|----------|-------------|-------|
| `positionX` | Horizontal offset | -100% to 100% |
| `positionY` | Vertical offset | -100% to 100% |
| `opacity` | Transparency | 0 to 1 |
| `scale` | Size multiplier | 0.1 to 2 |
| `rotation2D` | Rotation in degrees | -180° to 180° |

## Config Format

```json
{
  "htmlElements": [
    {
      "id": "sim-abc123",
      "name": "Hero Title",
      "selector": "#hero-title",
      "visible": true,
      "keyframes": [
        {
          "scrollPosition": 0,
          "positionX": 0,
          "positionY": 0,
          "opacity": 1,
          "scale": 1,
          "rotation2D": 0
        },
        {
          "scrollPosition": 0.5,
          "positionX": 0,
          "positionY": -50,
          "opacity": 0.5,
          "scale": 0.8,
          "rotation2D": 10
        }
      ]
    }
  ]
}
```

## Development

```bash
# Install dependencies
pnpm install

# Start dev server
pnpm dev

# Build for production
pnpm build
```

## License

MIT
