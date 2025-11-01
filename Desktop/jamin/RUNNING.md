# Running the project (local dev notes)

This project was developed and tested on macOS. If you run into PHP startup errors mentioning Herd (missing `herd-*.so` or `dump-loader.php`), use the Homebrew PHP binary to run artisan commands.

Preferred (Homebrew PHP):

```bash
# from project root
/opt/homebrew/bin/php artisan serve --host=127.0.0.1 --port=8000
```

If `php` points to Herd and you want to use Homebrew PHP by default:

```bash
# for zsh
export PATH="/opt/homebrew/bin:$PATH"
# add the above to ~/.zshrc to persist
```

Optional: remove Herd php.ini references

If PHP still tries to load Herd extensions, open the loaded `php.ini` (check with `php --ini`) and remove or comment out any `extension=` lines that refer to Herd paths such as `/Applications/Herd.app/Contents/Resources/herd-ext/herd-84-arm64.so` and any `require` lines to Herd `valet/dump-loader.php`. Be careful and back up `php.ini` first.

Testing

Run the test suite with vendor PHPUnit:

```bash
./vendor/bin/phpunit
```

Or run a specific test:

```bash
./vendor/bin/phpunit --filter MagazijnTest -v
```

If you want, I can create a small GitHub Actions workflow to run tests on push.
