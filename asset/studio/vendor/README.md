# Moneta avatar runtime

The browser bundle embeds `@bible-strong/avatar-web@1.3.0` and
`@bible-strong/avatar-core@1.3.0`, with the dependency notices beside it.
The Moneta editor, presets, and CodeIgniter storage are implemented in this repository.

To rebuild the bundle in a separate Node workspace, install
`@bible-strong/avatar-web@1.3.0`, `@bible-strong/avatar-core@1.3.0` and `esbuild@0.25.12`.
Run from a workspace where those packages can be resolved by esbuild. Bundle
`avatar-runtime-entry.ts` with
`esbuild avatar-runtime-entry.ts --bundle --minify --format=esm --target=es2020 --legal-comments=eof --outfile=avatar-runtime.js`.
The MIT-licensed web renderer source is in `avatar-web-moneta.ts`, with Moneta’s
frame callback, deterministic seeking, and explicit clip playback for the timeline.
