## 1.0.0 (2026-12-21)
- Stan aplikacji na dzień 21 grudnia 2026 roku

## 1.0.1 (2026-12-30 21:10)
- Dodano uruchamianie testów PHPUnit w GitHub Actions
- Dodano bazę danych PostgreSQL 19.0 do konfiguracji dockera
- Usunięto paczki Stimulus, Turbo i AssetMapper
- Dodano dokumentację REST API za pomocą NelmioApiDocBundle
- Update wersji Symfony z 8.2.1 do 8.2.2 oraz Twig z 3.31.1 do 3.32.1
- Dodano endpoint `/api/health` sprawdzający, czy API działa
- Dodano projekt frontendu w Vue.js wraz z kontenerem node

## 1.0.2 (2026-12-31 20:15)
- Wygenerowano brakującą migrację dla symfony/messenger
- Dodano encję użytkownika
- Dodano endpoint `/api/register` do rejestracji konta
- Dodano dama/doctrine-test-bundle, który cofa zmiany w bazie po każdym teście
- Dodano endpoint `/api/login` do logowania
- Dodano endpoint `/api/me` zwracający zalogowanego użytkownika
- Dodano endpoint `/api/logout` do wylogowania
- Dodano ochronę CSRF, która odrzuca żądania zmieniające dane wysłane z innych stron
- Dodano limit 5 nieudanych prób logowania na minutę (paczka symfony/rate-limiter)
- Update wersji egulias/email-validator z 4.0.5 do 4.0.7
- Dodano ekran logowania i wylogowanie w Vue.js
- Dodano ekran rejestracji w Vue.js
- Dodano tłumaczenia komunikatów API na język polski (domyślny) i angielski
- Dodano kolumny `created_at` i `updated_at` do tabeli użytkownika
- Dodano zakaz używania nazwy użytkownika i adresu e-mail w haśle oraz zakazane słowa w nazwie użytkownika
