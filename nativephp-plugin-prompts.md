# NativePHP Mobile Plugin Prompt Pack

Prompts for building a new NativePHP Mobile plugin with AI, modelled on `nativephp/{your-plugin}` and checked against the NativePHP v4 plugin docs.

## How to use

1. Fill in the **Plugin brief** (section 1).
2. Start a new AI chat. Paste the brief and the **Master context** (section 2).
3. Run the prompts in section 3 one at a time, or use the **one-shot prompt** (section 4).
4. Run the **review prompt** (section 5) before building on a device.
5. If your AI tool can read files, also attach the `{your-plugin}` folder.

---

## 1. Plugin brief (fill this in)

```text
Vendor:            {{vendor}}              e.g. acme
Package name:      {{vendor}}/mobile-{{slug}}
PHP namespace:     {{Vendor}}\{{Name}}
Bridge namespace:  {{Name}}                e.g. Clipboard
Android package:   com.{{vendor}}.plugins.{{slug}}
What it does:      {{one paragraph}}

Functions (repeat per function):
  - name: {{Name}}.{{Action}}
    PHP method: {{action}}({{params}}): {{return type}}
    Parameters: {{name, type, required?}}
    Returns:    {{keys and types}}
    Behaviour:  {{immediate result, or starts something and reports later by event}}

Events:       {{none, or event names and payloads}}
Permissions:  {{Android permissions and iOS usage descriptions, or none}}
Native APIs:  {{if known, e.g. ClipboardManager / UIPasteboard}}
Minimum OS:   Android API {{26}}, iOS {{18.0}}
Core version: nativephp/mobile {{^3.0 || ^4.0}}
```

---

## 2. Master context (paste once per chat)

```text
You are a senior Laravel, Kotlin and Swift engineer building a NativePHP Mobile
plugin. A plugin is a Composer package of type "nativephp-plugin" containing PHP
code, native Android and iOS code, and a nativephp.json manifest.

Call flow: PHP facade -> nativephp_call('Ns.Action', json) -> native
BridgeFunction class -> response back to PHP. JavaScript apps reach the same
functions by POSTing {method, params} to /_native/api/call.

Layout:
  composer.json
  nativephp.json
  src/{{Name}}ServiceProvider.php
  src/{{Name}}.php
  src/Facades/{{Name}}.php
  src/Events/                      (only if there are events)
  src/Testing/{{Name}}Macros.php
  resources/android/src/*.kt
  resources/ios/Sources/*.swift
  resources/js/{{slug}}.js
  resources/boost/guidelines/core.blade.php
  tests/  phpunit.xml  .github/workflows/tests.yml  README.md  LICENSE  .gitignore

Rules:
- Use my vendor namespace. Never use Native\Mobile\* for my own classes.
- Every manifest function has both an Android class and a Swift type, with
  names matching the code exactly.
- Request only the permissions and dependencies the code uses.
- Android implements BridgeFunction.execute(parameters: Map<String, Any>).
  iOS implements BridgeFunction.execute(parameters: [String: Any]) throws.
- Report failures honestly. Never return success before knowing the work
  started. For slow or user-driven work, return "started" and send the outcome
  as an event.
- Do not invent NativePHP APIs. If unsure of a class, import or response shape,
  say so and tell me which file in vendor/nativephp/mobile to check.
- Reply with complete files, each headed by its path.

Wait for my next message before writing code.
```

---

## 3. Step-by-step prompts

Each one names the file in `{your-plugin}` that it is modelled on.

### 3.1 Scaffold and Composer
*Reference: `composer.json`, `.gitignore`, `LICENSE`*

```text
Create composer.json, .gitignore and an MIT LICENSE (my name: {{author}}).
composer.json needs: type "nativephp-plugin"; require php ^8.2 and
nativephp/mobile; require-dev orchestra/testbench and pestphp/pest; PSR-4
autoload for src/ and tests/; scripts.test = pest; allow-plugins for
pestphp/pest-plugin; extra.laravel.providers; extra.nativephp.manifest =
"nativephp.json". Do not write composer.lock; Composer generates it.
```

### 3.2 Manifest
*Reference: `nativephp.json`*

```text
Create nativephp.json with: namespace; bridge_functions (name, android as the
full Kotlin class path, ios as EnumName.ClassName, description); android
(min_version, permissions, dependencies.implementation, and activities,
services or init_function only if needed); ios (min_version, info_plist,
dependencies.swift_packages and pods); events (fully qualified PHP class names).
Explain each permission and dependency in one line.
```

### 3.3 PHP layer
*Reference: `src/BrowserServiceProvider.php`*

```text
Create the service provider, main class and facade.
- The provider binds the class as a singleton. It registers test macros only
  when running unit tests AND FakeBridge exists AND method_exists(FakeBridge::
  class, 'macro'), so older cores do not crash.
- Each method validates input before calling native code, checks
  function_exists('nativephp_call'), sends json_encode'd parameters, handles a
  null or malformed reply, and returns a typed value.
- State which response shape you expect (top level or under "data") and tell me
  how to verify it in my installed core.
```

### 3.4 Android
*Reference: `resources/android/BrowserFunctions.kt`, `AuthTab.kt`*

```text
Write the Kotlin under resources/android/src/ with my package declaration.
- One object {{Name}}Functions, one class per function implementing
  BridgeFunction, taking FragmentActivity or Context only if needed.
- Validate parameters; throw BridgeError.InvalidParameters or
  BridgeError.ExecutionFailed with a useful message.
- Add KDoc listing parameters and returns. Log failures, but never log tokens,
  full URLs with query strings, or other user data.
- Handle: no app able to service an Intent, activity recreation, process death,
  repeated calls while one is pending, and permission denial.
- Put long-lived lifecycle logic in its own file, wired through
  android.init_function and NativePHPLifecycle, without duplicate
  subscriptions.
- Declare any new Activity in the manifest with exported=false unless it must
  receive outside intents.
```

### 3.5 iOS
*Reference: `resources/ios/BrowserFunctions.swift`*

```text
Write the Swift under resources/ios/Sources/.
- One enum {{Name}}Functions containing one class per function implementing
  BridgeFunction.
- Guard parameters and throw BridgeError.invalidParameters.
- Run UIKit work on the main thread. If you must wait for a result, first
  consider which thread execute() runs on: never block the main thread while
  waiting for work queued on it. Prefer events for asynchronous results.
- Find the foreground-active window scene and topmost view controller.
- Keep a strong reference to any session or delegate until it finishes.
- Match the Android return keys and error behaviour exactly.
- If reading the app's .env, ignore commented lines and empty values.
```

### 3.6 JavaScript
*Reference: the JavaScript usage in `README.md`*

```text
Create resources/js/{{slug}}.js exporting one documented function per bridge
function. Use a shared bridgeCall(method, params) that POSTs to
/_native/api/call, checks response.ok, and throws a clear error. Export both
named functions and a {{Name}} object, and use that same spelling in all docs.
```

### 3.7 Events (skip if none; the browser plugin has none)

```text
For each event, create a PHP class in src/Events with public constructor
properties (include a nullable $id to match requests to results), list it in
nativephp.json, and dispatch it:
- Swift, on the main thread:
  LaravelBridge.shared.send?("{{FQCN}}", payload)
- Kotlin, on the main looper:
  NativeActionCoordinator.dispatchEvent(activity, "{{FQCN}}", json.toString())
Send success, failure and cancel outcomes. Show a Livewire listener using
#[OnNative(EventClass::class)].
```

### 3.8 Test macros and tests
*Reference: `src/Testing/BrowserMacros.php`, `tests/*`, `phpunit.xml`*

```text
Create:
1. FakeBridge macros in browser-plugin style: assert<Action>(?expected),
   assertNothing<Actioned>(), returning the bridge for chaining. Any helper the
   macro closures call must be public.
2. tests/TestCase.php (Testbench, loading NativeServiceProvider and mine),
   tests/Pest.php and phpunit.xml.
3. PluginTest.php: valid JSON, required fields, every manifest class exists in
   the Kotlin and Swift (search resources/**/src and Sources), provider maps to
   a file, permissions are exactly those expected.
4. BridgeTest.php: exact method and payload, success, failure, missing key,
   unscripted call, invalid input never reaches the bridge, call counts and no
   cross-calls.
5. MacrosTest.php: each macro passing and failing; skip if FakeBridge has no
   macro support.
```

### 3.9 CI
*Reference: `.github/workflows/tests.yml`*

```text
Create a GitHub Actions workflow on push and pull_request to main with
read-only permissions: a Pest job (PHP 8.4) and a Pint --test job. Check whether
the nativephp/mobile version I target is a stable Packagist release. If not, add
the VCS repository https://github.com/nativephp/mobile-air, set
minimum-stability dev with prefer-stable, and require dev-main.
```

### 3.10 Docs and AI guidelines
*Reference: `README.md`, `resources/boost/guidelines/core.blade.php`*

```text
Write README.md: what it does, install, registration
(php artisan native:plugin:register {{vendor}}/mobile-{{slug}}), PHP and
JavaScript usage, each method with platform differences, when to use which,
events, permissions, testing helpers, limitations. Then write a short Boost
guideline in core.blade.php with code snippets wrapped in @verbatim. Every name
and import must match the code. Leave out .github/funding.yml unless I give you
funding accounts.
```

---

## 4. One-shot prompt

```text
[Paste the Plugin brief and Master context, removing the last "Wait" line.]

Build the whole plugin. Work in this order: composer.json, nativephp.json, PHP,
Kotlin, Swift, JavaScript, events, test macros, tests, CI, README, Boost
guidelines. First show the file tree and a table mapping each bridge function to
its PHP method, Kotlin class and Swift class. List assumptions and anything you
could not verify. Then output every file in full, with no placeholders or TODOs.
If you run out of space, stop at a file boundary and continue when I say "next".
```

---

## 5. Review prompt

```text
Review this plugin as a hostile reviewer. Report problems with file, line,
impact and fix. Check:
1. Manifest names against Kotlin, Swift, PHP and JavaScript names.
2. Android and iOS returning the same keys and failure behaviour.
3. Any success returned before the operation is known to have started.
4. Main-thread blocking, race conditions and unretained delegates.
5. Behaviour after process death, rotation and repeated calls.
6. Unused or missing permissions and dependencies.
7. Sensitive data in logs.
8. Docs that disagree with the code.
9. Tests that only search source text and would pass with broken behaviour.
Then give me a manual test checklist for a real Android and iOS device.
```

Then run:

```bash
composer test
php artisan native:plugin:validate
php artisan native:install --force
php artisan native:run
```

### Fixing build errors

```text
This build failed on {{Android|iOS}}. Core version: {{x}}. Error: {{paste log}}.
Relevant files: {{paste}}. Explain the root cause, then give only the corrected
files. Do not change public PHP or JavaScript method names.
```

---

## 6. Worked example brief

```text
Vendor:            acme
Package name:      acme/mobile-clipboard
PHP namespace:     Acme\Clipboard
Bridge namespace:  Clipboard
Android package:   com.acme.plugins.clipboard
What it does:      Copy and read plain text on the device clipboard.
Functions:
  - Clipboard.Copy:  copy(string $text): bool      returns {success}
  - Clipboard.Paste: paste(): ?string              returns {success, text}
Events:       none
Permissions:  none
Native APIs:  ClipboardManager / UIPasteboard
```

---

## Appendix: what to copy from {your-plugin}, and what not to

**Copy:** small manifest, one class per function, thin PHP layer, readable test macros, version guards, comments that explain *why*.

**Change in your plugin** (from reading the code, not from running it):

| Observation | Do instead |
|---|---|
| Native files sit directly in `resources/android` and `resources/ios` | Use `android/src` and `ios/Sources`, as the current docs show |
| The facade, `Browser` class and JavaScript client are not in this package (they are expected from core) | Ship your own |
| Provider uses the first-party `Native\Mobile\Providers` namespace | Use your vendor namespace |
| iOS `OpenAuth` returns success before the session starts | Return the real result or send an event |
| iOS `.env` pattern can match a commented line, or take the next line when the value is empty | Anchor to the line start and allow only spaces or tabs around `=` |
| iOS `Open` and `OpenInApp` wait on a semaphore for main-thread work | Confirm the calling thread, or use events |
| README imports `Browser`, Boost guideline imports `browser` | Pick one spelling and test it |
| iOS minimum is 18.2 | Choose the lowest version your APIs and core support |
