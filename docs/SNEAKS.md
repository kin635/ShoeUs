# Running the local Sneaks API

This project includes a small local Sneaks API used by the Laravel app to populate product data.

- Start the Sneaks server (PowerShell):

```powershell
npm run sneaks
```

- Start Laravel (PowerShell) in a separate terminal:

```powershell
php artisan serve
```

- Or run both together (requires `concurrently` which is included in `devDependencies`):

```powershell
npm run dev:sneaks
```

If you previously tried `node run sneaks` or used `&` to background the process in PowerShell, that will not behave as expected on Windows. Use the commands above instead.
