# vue-stack

A minimal Vue starter template with modern tooling for building single‑page applications.

## Features
- Vue (component-driven UI)
- Fast dev server and bundling
- Simple conventions for router, store, and components

## Prerequisites
- Node.js 14+ (or newer)
- npm, yarn, or pnpm

## Quick start
```bash
git clone <repo-url> vue-stack
cd vue-stack
npm install           # or yarn / pnpm install
npm run dev           # start development server
```

## Available scripts
- npm run dev — start development server
- npm run build — produce production build
- npm run preview — locally preview production build
- npm run lint — run linters
- npm run test — run tests (if configured)

Adjust scripts in package.json to match your chosen tooling (Vite, Vue CLI, Webpack).

## Project layout
```
/src
    /assets
    /components
    /views
    /router
    /store
    main.js
/public
    index.html
package.json
README.md
```

## Environment
Create a `.env` file for environment variables as needed:
```
VUE_APP_API_URL=https://api.example.com
```

## Contributing
Contributions welcome. Open an issue or submit a pull request with a clear description and tests when applicable.

## License
MIT