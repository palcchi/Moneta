# Moneta avatar runtime

The browser bundle embeds `@bible-strong/avatar-web@1.3.0` and
`@bible-strong/avatar-core@1.3.0`, with the dependency notices beside it.
The Moneta editor, presets, and CodeIgniter storage are implemented in this repository.

To rebuild the bundle in a separate Node workspace, install
`@bible-strong/avatar-web@1.3.0`, `@bible-strong/avatar-core@1.3.0` and `esbuild@0.25.12`.
Create an entry module containing:

```js
export {createAvatar} from '@bible-strong/avatar-web';
export {surfacePresets, readCharacter, states, stateNames, clips, clipNames, faceNames} from '@bible-strong/avatar-core';
```

Bundle it with `esbuild runtime.js --bundle --minify --format=esm --target=es2020 --legal-comments=eof --outfile=avatar-runtime.js`.
