-bash-4.2$ cd /var/www/vhosts/etaxplanner.com/httpdocs && composer audit --no-dev
Found 133 security vulnerability advisories affecting 18 packages:
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/guzzle                                                                |
| Severity          | high                                                                             |
| CVE               | NO CVE                                                                           |
| Title             | Proxy request header used as the HTTP proxy on CLI application servers in        |
|                   | guzzlehttp/guzzle                                                                |
| URL               | https://github.com/guzzle/guzzle/security/advisories/GHSA-jxpx-53gf-mvvw         |
| Affected versions | >=7.0.0,<7.19.1|>=8.0.0,<8.8.1                                                   |
| Reported at       | 2026-12-17T00:48:11+00:00                                                        |
| Advisory ID       | PKSA-m2sm-vwsc-j9wy                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/guzzle                                                                |
| Severity          | low                                                                              |
| CVE               | NO CVE                                                                           |
| Title             | Response header lines misread as separate headers in guzzlehttp/guzzle           |
| URL               | https://github.com/guzzle/guzzle/security/advisories/GHSA-q8xj-qg45-4pvq         |
| Affected versions | <7.17.4|>=8.0.0,<8.6.4                                                           |
| Reported at       | 2026-12-07T03:07:02+00:00                                                        |
| Advisory ID       | PKSA-3vmw-783p-b41f                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/guzzle                                                                |
| Severity          | low                                                                              |
| CVE               | NO CVE                                                                           |
| Title             | Proxy credentials disclosed to tunneled origins by the stream handler in         |
|                   | guzzlehttp/guzzle                                                                |
| URL               | https://github.com/guzzle/guzzle/security/advisories/GHSA-fhrc-5gm6-wm85         |
| Affected versions | >=7.3.0,<7.17.1|>=8.0.0,<8.6.1                                                   |
| Reported at       | 2026-12-01T16:52:08+00:00                                                        |
| Advisory ID       | PKSA-qbjw-g7cw-56zd                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/guzzle                                                                |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | Malformed proxy URL can silently bypass the configured proxy in                  |
|                   | guzzlehttp/guzzle                                                                |
| URL               | https://github.com/guzzle/guzzle/security/advisories/GHSA-q8h8-pjjq-cq2h         |
| Affected versions | <7.16.5|>=8.0.0,<8.5.4                                                           |
| Reported at       | 2026-11-20T23:19:17+00:00                                                        |
| Advisory ID       | PKSA-3rbx-zm6m-g9fw                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/guzzle                                                                |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | Malformed bracketed host can bypass host-based checks in guzzlehttp/guzzle       |
| URL               | https://github.com/guzzle/guzzle/security/advisories/GHSA-hpvq-6rrx-pc47         |
| Affected versions | <7.16.3                                                                          |
| Reported at       | 2026-11-17T16:27:11+00:00                                                        |
| Advisory ID       | PKSA-ts7w-qjfc-3p2g                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/guzzle                                                                |
| Severity          | low                                                                              |
| CVE               | NO CVE                                                                           |
| Title             | URI fragments disclosed in stream handler request targets in guzzlehttp/guzzle   |
| URL               | https://github.com/guzzle/guzzle/security/advisories/GHSA-gqx6-m769-3x35         |
| Affected versions | <7.16.3|>=8.0.0,<8.5.2                                                           |
| Reported at       | 2026-11-17T16:27:07+00:00                                                        |
| Advisory ID       | PKSA-w3q2-571g-f8mk                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/guzzle                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-69245                                                                   |
| Title             | Noncanonical cookie domain keeps subdomain scope in guzzlehttp/guzzle            |
| URL               | https://github.com/guzzle/guzzle/security/advisories/GHSA-f7vp-7xgx-4w4r         |
| Affected versions | <7.15.2|>=8.0.0,<8.0.1                                                           |
| Reported at       | 2026-07-26T23:29:38+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/guzzle                                                                |
| Severity          | high                                                                             |
| CVE               | CVE-2026-69246                                                                   |
| Title             | Noncanonical host can bypass host-based checks in guzzlehttp/guzzle              |
| URL               | https://github.com/guzzle/guzzle/security/advisories/GHSA-v5mv-p594-2x33         |
| Affected versions | <7.15.2|>=8.0.0,<8.0.1                                                           |
| Reported at       | 2026-07-26T23:29:34+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/guzzle                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-67355                                                                   |
| Title             | Host-only cookie scope is not preserved in guzzlehttp/guzzle                     |
| URL               | https://github.com/guzzle/guzzle/security/advisories/GHSA-wm3w-8rrp-j577         |
| Affected versions | <7.15.1                                                                          |
| Reported at       | 2026-07-18T11:26:02+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/guzzle                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-67354                                                                   |
| Title             | URI fragments disclosed in redirect Referer headers in guzzlehttp/guzzle         |
| URL               | https://github.com/guzzle/guzzle/security/advisories/GHSA-h95v-h523-3mw8         |
| Affected versions | <7.15.1                                                                          |
| Reported at       | 2026-07-18T11:25:58+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/guzzle                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-67353                                                                   |
| Title             | Unbounded response cookies risk denial of service in guzzlehttp/guzzle           |
| URL               | https://github.com/guzzle/guzzle/security/advisories/GHSA-f283-ghqc-fg79         |
| Affected versions | <7.15.1                                                                          |
| Reported at       | 2026-07-18T11:25:55+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/guzzle                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-67339                                                                   |
| Title             | Proxy-Authorization headers can be sent to origin servers in guzzlehttp/guzzle   |
| URL               | https://github.com/guzzle/guzzle/security/advisories/GHSA-94pj-82f3-465w         |
| Affected versions | <7.14.2                                                                          |
| Reported at       | 2026-07-14T18:17:49+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/guzzle                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-59883                                                                   |
| Title             | Cookie Disclosure and Injection via IP-Address Domains in guzzlehttp/guzzle      |
| URL               | https://github.com/guzzle/guzzle/security/advisories/GHSA-g446-98w2-8p5w         |
| Affected versions | <7.12.3                                                                          |
| Reported at       | 2026-06-23T15:29:54+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/guzzle                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-55767                                                                   |
| Title             | Dot-only cookie domains match all hosts                                          |
| URL               | https://github.com/guzzle/guzzle/security/advisories/GHSA-cwxw-98qj-8qjx         |
| Affected versions | <7.12.1                                                                          |
| Reported at       | 2026-06-18T14:12:49+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/guzzle                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-55568                                                                   |
| Title             | Silent HTTPS proxy downgrade to cleartext                                        |
| URL               | https://github.com/guzzle/guzzle/security/advisories/GHSA-wpwq-4j6v-78m3         |
| Affected versions | <7.12.1                                                                          |
| Reported at       | 2026-06-18T14:12:49+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/psr7                                                                  |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | Host Confusion via Incomplete Bracketed Host Validation in guzzlehttp/psr7       |
| URL               | https://github.com/guzzle/psr7/security/advisories/GHSA-jwvc-hj95-82hh           |
| Affected versions | <2.13.4                                                                          |
| Reported at       | 2026-11-17T16:27:04+00:00                                                        |
| Advisory ID       | PKSA-hrz5-55gq-w5ft                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/psr7                                                                  |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-59882                                                                   |
| Title             | Host Confusion via Weak URI Host Validation in guzzlehttp/psr7                   |
| URL               | https://github.com/guzzle/psr7/security/advisories/GHSA-c2w2-prh8-qm98           |
| Affected versions | <2.12.3                                                                          |
| Reported at       | 2026-06-23T15:23:02+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/psr7                                                                  |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-55766                                                                   |
| Title             | CRLF injection in HTTP start-line serialization                                  |
| URL               | https://github.com/guzzle/psr7/security/advisories/GHSA-vm85-hxw5-5432           |
| Affected versions | <2.12.1                                                                          |
| Reported at       | 2026-06-18T09:49:37+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/psr7                                                                  |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-49214                                                                   |
| Title             | CRLF injection via URI host component                                            |
| URL               | https://github.com/guzzle/psr7/security/advisories/GHSA-hq7v-mx3g-29hw           |
| Affected versions | <2.10.2                                                                          |
| Reported at       | 2026-05-25T22:58:15+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | guzzlehttp/psr7                                                                  |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-48998                                                                   |
| Title             | Host confusion via authority reinterpretation                                    |
| URL               | https://github.com/guzzle/psr7/security/advisories/GHSA-34xg-wgjx-8xph           |
| Affected versions | <2.10.2                                                                          |
| Reported at       | 2026-05-25T22:58:15+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | Operator injection in the two-argument form of whereRelation(), wherePivot() and |
|                   | whereNot()                                                                       |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-4829-mfp9-g3rr     |
| Affected versions | >=13.0.0,<13.46.0|<12.77.0                                                       |
| Reported at       | 2026-12-09T09:22:01+00:00                                                        |
| Advisory ID       | PKSA-t3j2-z489-s8s7                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | TrustProxies accepts non-path X-Forwarded-Prefix values, allowing generated URLs |
|                   | and password reset links to point to another host                                |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-mgcq-m6gm-6rf9     |
| Affected versions | <12.76.0|>=13.0.0,<13.46.0                                                       |
| Reported at       | 2026-12-09T00:00:00+00:00                                                        |
| Advisory ID       | PKSA-3hwq-8887-7jyg                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | Memory exhaustion in validation message formatting via placeholders in wildcard  |
|                   | array keys                                                                       |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-95r9-r7qm-3h5q     |
| Affected versions | <12.76.0|>=13.0.0,<13.46.0                                                       |
| Reported at       | 2026-12-09T00:00:00+00:00                                                        |
| Advisory ID       | PKSA-5dj2-fd25-jhbd                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | Unvalidated X-Forwarded-Prefix from trusted proxies allows URL injection into    |
|                   | generated URLs and password-reset mail                                           |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-584h-q53v-xhgf     |
| Affected versions | <12.76.0|>=13.0.0,<13.46.0                                                       |
| Reported at       | 2026-12-09T00:00:00+00:00                                                        |
| Advisory ID       | PKSA-wc5q-4dzj-9kcd                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | Unescaped Vite asset tag attributes with trusted X-Forwarded-Prefix allow HTML   |
|                   | injection in framework                                                           |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-ghf7-h74p-xxrm     |
| Affected versions | <12.76.0|>=13.0.0,<13.46.0                                                       |
| Reported at       | 2026-12-09T00:00:00+00:00                                                        |
| Advisory ID       | PKSA-xdzw-wz88-g4fr                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | Open redirect bypass in RedirectResponse::enforceSameOrigin() via backslash URL  |
|                   | parser mismatch                                                                  |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-fm9p-5jp3-v552     |
| Affected versions | <12.76.0|>=13.0.0,<13.46.0                                                       |
| Reported at       | 2026-12-09T00:00:00+00:00                                                        |
| Advisory ID       | PKSA-h3t8-9js4-fnmt                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | Distinct validation rule bypass with invalid UTF-8 array keys                    |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-c7rh-m4h3-jw44     |
| Affected versions | <12.75.0|>=13.0.0,<13.45.0                                                       |
| Reported at       | 2026-12-02T00:00:00+00:00                                                        |
| Advisory ID       | PKSA-8xww-thk8-8pd2                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | Denial of Service using the `distinct` validation rule                           |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-jrc9-gpx2-4p3r     |
| Affected versions | <12.75.0|>=13.0.0,<13.45.0                                                       |
| Reported at       | 2026-12-02T00:00:00+00:00                                                        |
| Advisory ID       | PKSA-72qz-99bg-gc1h                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | Input validation bypass using `distinct` empty keys                              |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-w89r-9vfr-qfrm     |
| Affected versions | <12.75.0|>=13.0.0,<13.45.0                                                       |
| Reported at       | 2026-12-02T00:00:00+00:00                                                        |
| Advisory ID       | PKSA-9k58-88tz-n56v                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | high                                                                             |
| CVE               | CVE-2026-142610                                                                  |
| Title             | Numeric validation can exhaust resources via extreme exponent input              |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-c25c-x5r7-2v5m     |
| Affected versions | <12.74.0|>=13.0.0,<13.44.1                                                       |
| Reported at       | 2026-11-24T16:11:28+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | low                                                                              |
| CVE               | CVE-2026-142622                                                                  |
| Title             | Cross-Origin Auth Token Leakage Through Broadcasting JSONP Callback              |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-ww2c-pqp9-rvrq     |
| Affected versions | <12.53.0                                                                         |
| Reported at       | 2026-11-18T13:25:22+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142636                                                                  |
| Title             | Sanctum guard can resolve the lowest-ID user when evaluated inside an            |
|                   | eager-loaded Eloquent relation definition                                        |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-vfxr-r8f8-gfmp     |
| Affected versions | <12.73.0                                                                         |
| Reported at       | 2026-11-18T12:40:46+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142637                                                                  |
| Title             | Fluent Rule::exists() and Rule::unique() where() values can be interpreted as    |
|                   | reserved predicates instead of literal values                                    |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-ch34-gjmh-c4hp     |
| Affected versions | <12.73.0|>=13.0.0,<13.43.0                                                       |
| Reported at       | 2026-11-17T14:56:30+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142644                                                                  |
| Title             | Quadratic regex backtracking in the decimal validation rule can cause denial of  |
|                   | service                                                                          |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-h84h-g58v-xg2h     |
| Affected versions | <12.73.0|>=13.0.0,<13.43.0                                                       |
| Reported at       | 2026-11-17T14:56:30+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142641                                                                  |
| Title             | File validation bypass via empty input field colliding with an upload in         |
|                   | Request::all()                                                                   |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-hxc4-wvjf-r59p     |
| Affected versions | <12.73.0|>=13.0.0,<13.43.0                                                       |
| Reported at       | 2026-11-17T14:56:30+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142642                                                                  |
| Title             | XSS via unescaped Stringable values in Blade component attribute bag             |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-hv67-wfqj-w9xv     |
| Affected versions | <12.73.0|>=13.0.0,<13.43.0                                                       |
| Reported at       | 2026-11-17T14:56:30+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142623                                                                  |
| Title             | Unbounded $ref chain resolution in Illuminate\JsonSchema\Deserializer allows     |
|                   | denial of service                                                                |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-cgwv-q695-mj8g     |
| Affected versions | <12.73.0|>=13.0.0,<13.43.0                                                       |
| Reported at       | 2026-11-17T14:56:30+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142643                                                                  |
| Title             | Validation exists rule can be bypassed with integer or boolean input on          |
|                   | MySQL/MariaDB                                                                    |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-wwq3-m3j5-wv66     |
| Affected versions | <12.73.0|>=13.0.0,<13.43.0                                                       |
| Reported at       | 2026-11-17T14:56:30+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142638                                                                  |
| Title             | Unescaped bound attributes on Blade dynamic components that resolve to           |
|                   | class-based components                                                           |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-9966-43cq-4mpr     |
| Affected versions | <12.73.0|>=13.0.0,<13.43.0                                                       |
| Reported at       | 2026-11-17T14:56:30+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | low                                                                              |
| CVE               | CVE-2026-142626                                                                  |
| Title             | Markdown secured encoding bypassed when Blade views are cached                   |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-5xc4-gpwg-p8wq     |
| Affected versions | <12.73.0|>=13.0.0,<13.43.0                                                       |
| Reported at       | 2026-11-17T14:56:30+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142635                                                                  |
| Title             | IP Spoofing via Host Header in TrustProxies Middleware Forge/Vapor               |
|                   | Auto-Detection                                                                   |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-559m-v249-7qw2     |
| Affected versions | <12.73.0|>=13.0.0,<13.43.0                                                       |
| Reported at       | 2026-11-17T14:56:30+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142634                                                                  |
| Title             | Eloquent mass-assignment guard bypass via attribute-name normalization mismatch  |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-6pxv-c29g-cc5h     |
| Affected versions | <12.73.0|>=13.0.0,<13.43.0                                                       |
| Reported at       | 2026-11-17T14:56:30+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142611                                                                  |
| Title             | Empty array key validation bypass                                                |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-cq3g-fj94-c8p3     |
| Affected versions | <12.73.0|>=13.0.0,<13.43.0                                                       |
| Reported at       | 2026-11-17T14:56:30+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142645                                                                  |
| Title             | Temporary signed URL expiration bypass                                           |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-v5ch-g375-82r6     |
| Affected versions | <12.72.0|>=13.0.0,<13.41.0                                                       |
| Reported at       | 2026-11-11T13:52:08+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142647                                                                  |
| Title             | Temporary signed URL expiration bypass via unencoded numeric-keyed route         |
|                   | parameters                                                                       |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-6rv8-qj5v-p8ch     |
| Affected versions | <12.72.0|>=13.0.0,<13.41.0                                                       |
| Reported at       | 2026-11-11T13:51:58+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142624                                                                  |
| Title             | Nested sometimes validation rules skipped when value is __missing__              |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-f3ph-5p6j-34xr     |
| Affected versions | <12.72.0|>=13.0.0,<13.43.0                                                       |
| Reported at       | 2026-11-10T15:47:40+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142625                                                                  |
| Title             | Denial of service in email validation via oversized Unicode domains              |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-cvfq-f547-rv2g     |
| Affected versions | <12.72.0|>=13.0.0,<13.43.0                                                       |
| Reported at       | 2026-11-10T15:47:40+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | low                                                                              |
| CVE               | CVE-2026-128083                                                                  |
| Title             | Task Output Injection - Concurrency Process                                      |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-63hm-g96r-2m2q     |
| Affected versions | <12.71.0|>=13.0.0,<13.40.0                                                       |
| Reported at       | 2026-11-03T15:08:56+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | high                                                                             |
| CVE               | CVE-2026-142612                                                                  |
| Title             | Denial of service via crafted JSON request body                                  |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-8h64-cpq2-9h2g     |
| Affected versions | <12.74.0|>=13.0.0,<13.38.0                                                       |
| Reported at       | 2026-10-20T10:47:31+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | low                                                                              |
| CVE               | CVE-2026-102279                                                                  |
| Title             | XSS in Debug Page Information                                                    |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-jh5r-qr3c-85q8     |
| Affected versions | <12.69.0|>=13.0.0,<13.30.0                                                       |
| Reported at       | 2026-09-01T13:20:40+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | critical                                                                         |
| CVE               | CVE-2026-114509                                                                  |
| Title             | Token-based API guard Auth Bypass                                                |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-f9x3-7vq9-cph6     |
| Affected versions | <10.50.4|>=11.0.0,<11.56.1|>=12.0.0,<12.68.0|>=13.0.0,<13.27.0                   |
| Reported at       | 2026-08-25T14:17:39+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142649                                                                  |
| Title             | `in` / `Rule::in` validation rule bypass via loose comparison                    |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-h2hg-mfj4-rg7q     |
| Affected versions | <12.67.0|>=13.0.0,<13.26.0                                                       |
| Reported at       | 2026-08-18T12:32:15+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142648                                                                  |
| Title             | Storage Signed URL Mode Confusion                                                |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-gvpq-g4gw-8p4x     |
| Affected versions | <12.67.0|>=13.0.0,<13.26.0                                                       |
| Reported at       | 2026-08-18T12:32:15+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-142650                                                                  |
| Title             | SQL Injection in Laravel PostgreSQL Query Grammar                                |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-hmj2-jgmw-v4m4     |
| Affected versions | <12.67.0|>=13.0.0,<13.24.0                                                       |
| Reported at       | 2026-08-04T15:56:30+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-48041                                                                   |
| Title             | Temporary Signed URL Path Confusion                                              |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-crmm-hgp2-wgrp     |
| Affected versions | <12.61.1|>=13.0.0,<13.12.0                                                       |
| Reported at       | 2026-05-26T23:40:47+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | laravel/framework                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2025-27515                                                                   |
| Title             | Laravel has a File Validation Bypass                                             |
| URL               | https://github.com/laravel/framework/security/advisories/GHSA-78fx-h6xr-vch4     |
| Affected versions | <10.48.29|>=11.0.0,<11.44.1|>=12.0.0,<12.1.1                                     |
| Reported at       | 2025-03-05T15:32:37+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | max_autocompleted_cells and max_placeholder_entries can be sidestepped: ~32 KB   |
|                   | of Markdown exhausts a 128M memory_limit                                         |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-3jp3-hwvj-8g |
|                   | 9p                                                                               |
| Affected versions | >=2.6.0,<2.11.1                                                                  |
| Reported at       | 2026-12-22T01:50:11+00:00                                                        |
| Advisory ID       | PKSA-pfdn-kcbw-n4m7                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | Inefficient regular expressions allow denial of service, especially with PCRE    |
|                   | JIT disabled                                                                     |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-jj45-w5cj-2h |
|                   | c8                                                                               |
| Affected versions | <=2.10.8                                                                         |
| Reported at       | 2026-11-25T20:11:52+00:00                                                        |
| Advisory ID       | PKSA-2bmm-q557-5vc9                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | low                                                                              |
| CVE               | NO CVE                                                                           |
| Title             | `max_delimiters_per_line` undercounted long delimiter runs                       |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-h4px-59g8-q3 |
|                   | 7c                                                                               |
| Affected versions | >=2.6.0,<2.10.8                                                                  |
| Reported at       | 2026-11-24T15:45:56+00:00                                                        |
| Advisory ID       | PKSA-m1cp-gj4q-vmzp                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | Excessive backtracking in AttributesExtension attribute list parsing             |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-8q9g-2c37-97 |
|                   | xp                                                                               |
| Affected versions | >=2.0.0,<2.10.8                                                                  |
| Reported at       | 2026-11-24T15:45:54+00:00                                                        |
| Advisory ID       | PKSA-r8hh-2rbv-9n38                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | DisallowedRawHtml bypassed when a disallowed tag name ends the raw-HTML literal: |
|                   | `<script` alone survives the shipped GFM defaults, giving stored XSS to anyone   |
|                   | who can post Markdown                                                            |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-97jj-33gv-5x |
|                   | f9                                                                               |
| Affected versions | >=1.3.0,<=2.10.1                                                                 |
| Reported at       | 2026-09-21T12:30:13+00:00                                                        |
| Advisory ID       | PKSA-m2dq-1fhr-29b1                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | high                                                                             |
| CVE               | NO CVE                                                                           |
| Title             | Quadratic-time denial of service in the GitHub Flavored Markdown Table extension |
|                   | block-start scan                                                                 |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-3q6v-r5mr-hx |
|                   | v8                                                                               |
| Affected versions | >=2.0.0,<=2.10.1                                                                 |
| Reported at       | 2026-09-21T12:30:10+00:00                                                        |
| Advisory ID       | PKSA-m4t9-vsgq-8khn                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | high                                                                             |
| CVE               | CVE-2026-86428                                                                   |
| Title             | Denial of service via distinctly-named attributes in the Attributes extension    |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-8rr7-cvq3-gm |
|                   | fh                                                                               |
| Affected versions | >=1.5.0,<2.10.0                                                                  |
| Reported at       | 2026-08-11T16:15:23+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | high                                                                             |
| CVE               | NO CVE                                                                           |
| Title             | Denial of service in the SmartPunct and Attributes extensions                    |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-jjv6-8j6v-6j |
|                   | 52                                                                               |
| Affected versions | >=1.5.0,<2.9.1                                                                   |
| Reported at       | 2026-08-09T14:23:04+00:00                                                        |
| Advisory ID       | PKSA-nv44-1b4d-6gjg                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | high                                                                             |
| CVE               | NO CVE                                                                           |
| Title             | XSS: `on*` event-handler filter in `AttributesExtension` bypassed with a U+000C  |
|                   | form feed                                                                        |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-f8fg-pg57-v4 |
|                   | j8                                                                               |
| Affected versions | >=2.7.0,<2.9.1                                                                   |
| Reported at       | 2026-08-09T14:23:04+00:00                                                        |
| Advisory ID       | PKSA-kr3s-894t-g5w2                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | high                                                                             |
| CVE               | NO CVE                                                                           |
| Title             | Denial of service via crafted code fences, reference links, and emphasis         |
|                   | delimiters                                                                       |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-j8pm-gj4c-rq |
|                   | 4x                                                                               |
| Affected versions | >=0.6.0,<2.9.1                                                                   |
| Reported at       | 2026-08-09T14:23:03+00:00                                                        |
| Advisory ID       | PKSA-9q1p-3s19-bp1q                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-71478                                                                   |
| Title             | AttributesExtension href/src unsafe-link filter bypass via embedded control      |
|                   | bytes                                                                            |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-29pj-957v-52 |
|                   | mc                                                                               |
| Affected versions | >=1.5.0,<=2.8.3                                                                  |
| Reported at       | 2026-08-03T14:16:57+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | Denial of service via deeply nested XML output                                   |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-mj63-m3rc-8p |
|                   | pr                                                                               |
| Affected versions | >=2.0.0,<2.8.4                                                                   |
| Reported at       | 2026-08-03T14:16:43+00:00                                                        |
| Advisory ID       | PKSA-5mzr-szzf-z6cn                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | high                                                                             |
| CVE               | NO CVE                                                                           |
| Title             | Denial of service via adjacent inline attribute blocks                           |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-g2gp-3wwq-f4 |
|                   | ph                                                                               |
| Affected versions | >=1.5.0,<2.8.4                                                                   |
| Reported at       | 2026-08-03T14:16:33+00:00                                                        |
| Advisory ID       | PKSA-mc58-w91n-f5gv                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | high                                                                             |
| CVE               | NO CVE                                                                           |
| Title             | Denial of service via colliding heading slugs                                    |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-mh25-x5hq-wr |
|                   | qp                                                                               |
| Affected versions | >=2.0.0,<2.8.4                                                                   |
| Reported at       | 2026-08-03T14:16:24+00:00                                                        |
| Advisory ID       | PKSA-cqd6-fg4n-nxpf                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | high                                                                             |
| CVE               | NO CVE                                                                           |
| Title             |  Denial of service via duplicate footnote definitions                            |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-jfm3-95jq-q3 |
|                   | rf                                                                               |
| Affected versions | >=1.5.0,<2.8.4                                                                   |
| Reported at       | 2026-08-03T14:16:13+00:00                                                        |
| Advisory ID       | PKSA-1q6p-sqkj-8mmj                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | high                                                                             |
| CVE               | CVE-2026-71488                                                                   |
| Title             | Quadratic-time denial of service when parsing crafted Markdown                   |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-2q4p-g7hv-5r |
|                   | gv                                                                               |
| Affected versions | >=0.6.0,<2.8.4                                                                   |
| Reported at       | 2026-08-03T14:16:02+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-33347                                                                   |
| Title             | Embed extension allowed_domains bypass                                           |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-hh8v-hgvp-g3 |
|                   | f5                                                                               |
| Affected versions | 2.3.0 - 2.8.1                                                                    |
| Reported at       | 2026-03-19T13:20:33+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/commonmark                                                                |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-30838                                                                   |
| Title             | DisallowedRawHtml extension bypass via whitespace in HTML tag names              |
| URL               | https://github.com/thephpleague/commonmark/security/advisories/GHSA-4v6x-c7xx-hw |
|                   | 9f                                                                               |
| Affected versions | 2.0.0 - 2.8.0                                                                    |
| Reported at       | 2026-03-05T21:38:08+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | league/flysystem                                                                 |
| Severity          | low                                                                              |
| CVE               | CVE-2026-102601                                                                  |
| Title             | Flysystem: WhitespacePathNormalizer's control-character (CorruptedPathDetected)  |
|                   | check is bypassed by malformed UTF-8 in the path, affecting every adapter        |
| URL               | https://github.com/advisories/GHSA-cxf4-7mrp-vvpr                                |
| Affected versions | <=3.35.2                                                                         |
| Reported at       | 2026-09-29T18:10:14+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | maatwebsite/excel                                                                |
| Severity          | high                                                                             |
| CVE               | CVE-2026-84374                                                                   |
| Title             | Laravel Excel writes exports outside the configured filesystem disk when given a |
|                   | caller-controlled path                                                           |
| URL               | https://github.com/advisories/GHSA-c7r6-vx3h-w5g2                                |
| Affected versions | >=3.1.8,<3.1.70                                                                  |
| Reported at       | 2026-09-08T20:40:47+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | nesbot/carbon                                                                    |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-141398                                                                  |
| Title             | isoFormat() and translatedFormat() take quadratic time in the length of the      |
|                   | format string                                                                    |
| URL               | https://github.com/CarbonPHP/carbon/security/advisories/GHSA-2v85-79j8-g549      |
| Affected versions | >=2.0.0,<=3.15.1                                                                 |
| Reported at       | 2026-12-02T10:40:00+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | nesbot/carbon                                                                    |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-140253                                                                  |
| Title             | CarbonInterval::fromString() takes quadratic time in the number of parts (CPU    |
|                   | exhaustion from a long duration string)                                          |
| URL               | https://github.com/CarbonPHP/carbon/security/advisories/GHSA-5m4p-gmwq-gpww      |
| Affected versions | >=1.25.0,<=3.15.1                                                                |
| Reported at       | 2026-12-02T10:39:45+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | phpoffice/phpspreadsheet                                                         |
| Severity          | high                                                                             |
| CVE               | CVE-2026-108359                                                                  |
| Title             | ODS Reader: Unbounded number-rows-repeated → CPU & Memory Exhaustion (DoS)       |
| URL               | https://github.com/PHPOffice/PhpSpreadsheet/security/advisories/GHSA-j2w7-387v-m |
|                   | 2rq                                                                              |
| Affected versions | >=4.0.0,<=5.9.0|>=3.3.0,<=3.10.7|>=2.2.0,<=2.4.7|>=2.0.0,<=2.1.18|<=1.30.6       |
| Reported at       | 2026-10-12T21:00:57+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | phpoffice/phpspreadsheet                                                         |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-108360                                                                  |
| Title             | SSRF whitelist bypass via unre-validated HTTP redirect in Drawing::setPath       |
|                   | external image loading                                                           |
| URL               | https://github.com/PHPOffice/PhpSpreadsheet/security/advisories/GHSA-2phh-27fw-q |
|                   | 4gc                                                                              |
| Affected versions | >=4.0.0,<=5.9.0|>=3.3.0,<=3.10.7|>=2.2.0,<=2.4.7|>=2.0.0,<=2.1.18|<=1.30.6       |
| Reported at       | 2026-10-12T20:56:43+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | phpoffice/phpspreadsheet                                                         |
| Severity          | high                                                                             |
| CVE               | CVE-2026-108358                                                                  |
| Title             | XmlScanner Bypass via ISO-2022 Escape Sequences Allows XXE and Denial of Service |
| URL               | https://github.com/PHPOffice/PhpSpreadsheet/security/advisories/GHSA-3x94-m842-9 |
|                   | 37c                                                                              |
| Affected versions | >=4.0.0,<=5.9.0|>=3.3.0,<=3.10.7|>=2.2.0,<=2.4.7|>=2.0.0,<=2.1.18|<=1.30.6       |
| Reported at       | 2026-10-12T20:49:30+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | phpoffice/phpspreadsheet                                                         |
| Severity          | high                                                                             |
| CVE               | CVE-2026-59931                                                                   |
| Title             | SSRF bypass via HTTP redirect in WEBSERVICE() domain whitelist                   |
| URL               | https://github.com/PHPOffice/PhpSpreadsheet/security/advisories/GHSA-6hq5-7373-4 |
|                   | 2rg                                                                              |
| Affected versions | >=4.0.0,<=5.8.0|>=3.3.0,<=3.10.6|>=2.2.0,<=2.4.6|>=2.0.0,<=2.1.17|<=1.30.5       |
| Reported at       | 2026-07-19T04:30:57+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | phpoffice/phpspreadsheet                                                         |
| Severity          | high                                                                             |
| CVE               | CVE-2026-59932                                                                   |
| Title             | Gnumeric reader unbounded gzip expansion causes memory exhaustion                |
| URL               | https://github.com/PHPOffice/PhpSpreadsheet/security/advisories/GHSA-2mrg-gjxq-2 |
|                   | gvr                                                                              |
| Affected versions | >=4.0.0,<=5.8.0|>=3.3.0,<=3.10.6|>=2.2.0,<=2.4.6|>=2.0.0,<=2.1.17|<=1.30.5       |
| Reported at       | 2026-07-19T04:29:26+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | phpoffice/phpspreadsheet                                                         |
| Severity          | high                                                                             |
| CVE               | CVE-2026-59933                                                                   |
| Title             | XLS/OLE sector-chain self-loop causes memory exhaustion                          |
| URL               | https://github.com/PHPOffice/PhpSpreadsheet/security/advisories/GHSA-xh5m-36r6-4 |
|                   | 7m3                                                                              |
| Affected versions | >=4.0.0,<=5.8.0|>=3.3.0,<=3.10.6|>=2.2.0,<=2.4.6|>=2.0.0,<=2.1.17|<=1.30.5       |
| Reported at       | 2026-07-19T04:28:17+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | phpoffice/phpspreadsheet                                                         |
| Severity          | critical                                                                         |
| CVE               | CVE-2026-45034                                                                   |
| Title             | CVE-2026-34084 patch bypass                                                      |
| URL               | https://github.com/PHPOffice/PhpSpreadsheet/security/advisories/GHSA-87m4-826x-3 |
|                   | crx                                                                              |
| Affected versions | <=1.30.4                                                                         |
| Reported at       | 2026-06-07T04:04:34+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | phpoffice/phpspreadsheet                                                         |
| Severity          | high                                                                             |
| CVE               | CVE-2026-40863                                                                   |
| Title             | CPU Denial of Service via Unbounded Row Index in SpreadsheetML XML Reader        |
| URL               | https://github.com/PHPOffice/PhpSpreadsheet/security/advisories/GHSA-84wq-86v6-x |
|                   | 5j6                                                                              |
| Affected versions | >=4.0.0,<=5.6.0|>=3.3.0,<=3.10.4|>=2.2.0,<=2.4.4|>=2.0.0,<=2.1.15|<=1.30.5       |
| Reported at       | 2026-04-28T23:50:56+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | phpoffice/phpspreadsheet                                                         |
| Severity          | high                                                                             |
| CVE               | CVE-2026-40902                                                                   |
| Title             | CPU Denial of Service via Unbounded Row Number in XLSX Row Dimensions            |
| URL               | https://github.com/PHPOffice/PhpSpreadsheet/security/advisories/GHSA-7c6m-4442-2 |
|                   | x6m                                                                              |
| Affected versions | >=4.0.0,<=5.6.0|>=3.3.0,<=3.10.4|>=2.2.0,<=2.4.4|>=2.0.0,<=2.1.15|<=1.30.3       |
| Reported at       | 2026-04-28T23:49:04+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | phpoffice/phpspreadsheet                                                         |
| Severity          | critical                                                                         |
| CVE               | CVE-2026-34084                                                                   |
| Title             | SSRF/RCE in IOFactory::load when $filename is user controlled                    |
| URL               | https://github.com/PHPOffice/PhpSpreadsheet/security/advisories/GHSA-q4q6-r8wh-5 |
|                   | cgh                                                                              |
| Affected versions | >=4.0.0,<=5.5.0|>=3.3.0,<=3.10.3|>=2.2.0,<=2.4.3|>=2.0.0,<=2.1.14|<=1.30.2       |
| Reported at       | 2026-04-28T23:47:52+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | phpoffice/phpspreadsheet                                                         |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-40296                                                                   |
| Title             | XSS via number format code with @ text placeholder bypasses htmlspecialchars in  |
|                   | HTML writer                                                                      |
| URL               | https://github.com/PHPOffice/PhpSpreadsheet/security/advisories/GHSA-hrmw-qprp-w |
|                   | gmc                                                                              |
| Affected versions | >=4.0.0,<=5.6.0|>=3.3.0,<=3.10.4|>=2.2.0,<=2.4.4|>=2.0.0,<=2.1.15|<=1.30.3       |
| Reported at       | 2026-04-26T21:21:41+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | phpoffice/phpspreadsheet                                                         |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-35453                                                                   |
| Title             | XSS via NumberFormat @ Text Substitution in HTML Writer                          |
| URL               | https://github.com/PHPOffice/PhpSpreadsheet/security/advisories/GHSA-6wpp-88cp-7 |
|                   | q68                                                                              |
| Affected versions | >=4.0.0,<=5.6.0|>=3.3.0,<=3.10.4|>=2.2.0,<=2.4.4|>=2.0.0,<=2.1.15|<=1.30.3       |
| Reported at       | 2026-04-26T21:20:11+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | psy/psysh                                                                        |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-25129                                                                   |
| Title             | Local Privilege Escalation via CWD .psysh.php auto-load                          |
| URL               | https://github.com/bobthecow/psysh/security/advisories/GHSA-4486-gxhx-5mg7       |
| Affected versions | >=0.12.0,<=0.12.18|<=0.11.22                                                     |
| Reported at       | 2026-01-30T17:37:22+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/error-handler                                                            |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-149630                                                                  |
| Title             | CVE-2026-149630: "{exception}" in Exception Messages Makes ErrorListener and     |
|                   | ErrorHandler Log the Whole Exception Once per Occurrence                         |
| URL               | https://symfony.com/cve-2026-149630                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8.2.2   |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-foundation                                                          |
| Severity          | high                                                                             |
| CVE               | CVE-2026-151726                                                                  |
| Title             | CVE-2026-151726: PdoSessionHandler Drops the TLS Options of PostgreSQL URLs,     |
|                   | Sending the Password in Clear to an Attacker on the Network Path                 |
| URL               | https://symfony.com/cve-2026-151726                                              |
| Affected versions | >=3.4.5,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2.0,<5.3.0|>=5.3 |
|                   | .0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,<6.3.0|>=6.3.0,< |
|                   | 6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3.0|>=7.3.0,<7.4. |
|                   | 0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8.2.2                  |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-foundation                                                          |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-151222                                                                  |
| Title             | CVE-2026-151222: Query Strings That PHP and Request::getUri() Read Differently   |
|                   | Let Clients Poison the HttpCache Entry of Another URL                            |
| URL               | https://symfony.com/cve-2026-151222                                              |
| Affected versions | >=5.2.0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6. |
|                   | 2.0,<6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0, |
|                   | <7.3.0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8. |
|                   | 2.2                                                                              |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-foundation                                                          |
| Severity          | low                                                                              |
| CVE               | CVE-2026-150267                                                                  |
| Title             | CVE-2026-150267: Sessions Encrypted with SodiumMarshaller Are Stored in          |
|                   | Plaintext When PHP Only Updates Their Timestamp                                  |
| URL               | https://symfony.com/cve-2026-150267                                              |
| Affected versions | >=5.1.0,<5.2.0|>=5.2.0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6. |
|                   | 1.0,<6.2.0|>=6.2.0,<6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0, |
|                   | <7.2.0|>=7.2.0,<7.3.0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1 |
|                   | .15|>=8.2.0,<8.2.2                                                               |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-foundation                                                          |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-149601                                                                  |
| Title             | CVE-2026-149601: Session Handlers That Don't Lock Let a Concurrent Request       |
|                   | Recreate a Session Destroyed by a Logout                                         |
| URL               | https://symfony.com/cve-2026-149601                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8.2.2   |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-foundation                                                          |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-149622                                                                  |
| Title             | CVE-2026-149622: Trusted Forwarded Headers Sent on Several Lines Let Clients     |
|                   | Choose Their IP                                                                  |
| URL               | https://symfony.com/cve-2026-149622                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8.2.2   |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-foundation                                                          |
| Severity          | high                                                                             |
| CVE               | CVE-2026-149603                                                                  |
| Title             | CVE-2026-149603: Crafted Multipart Requests Make FileBag Create Uploaded Files   |
|                   | That Point to Any Server File                                                    |
| URL               | https://symfony.com/cve-2026-149603                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8.2.2   |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-foundation                                                          |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-149602                                                                  |
| Title             | CVE-2026-149602: Malformed or Long Values in a Trusted Forwarded Header Let      |
|                   | Clients Choose Their IP                                                          |
| URL               | https://symfony.com/cve-2026-149602                                              |
| Affected versions | >=4.1.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2.0,<5.3.0|>=5.3.0,<5.4.0|>=5.4 |
|                   | .0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,<6.3.0|>=6.3.0,<6.4.0|>=6.4.0,< |
|                   | 6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3.0|>=7.3.0,<7.4.0|>=7.4.0,<7.4. |
|                   | 27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8.2.2                                 |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-foundation                                                          |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-133748                                                                  |
| Title             | CVE-2026-133748: NoPrivateNetworkHttpClient With Custom Subnets Lets IPv4-Mapped |
|                   | Addresses Through                                                                |
| URL               | https://symfony.com/cve-2026-133748                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.57|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.50|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.23|>=8.0.0,<8.1.0|>=8.1.0,<8.1.11                  |
| Reported at       | 2026-11-04T11:23:22+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-foundation                                                          |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-135802                                                                  |
| Title             | CVE-2026-135802: Generated URLs Can Point to a Host Chosen by the Client         |
| URL               | https://symfony.com/cve-2026-135802                                              |
| Affected versions | >=2.0.0,<2.1.0|>=2.1.0,<2.2.0|>=2.2.0,<2.3.0|>=2.3.0,<2.4.0|>=2.4.0,<2.5.0|>=2.5 |
|                   | .0,<2.6.0|>=2.6.0,<2.7.0|>=2.7.0,<2.8.0|>=2.8.0,<3.0.0|>=3.0.0,<3.1.0|>=3.1.0,<3 |
|                   | .2.0|>=3.2.0,<3.3.0|>=3.3.0,<3.4.0|>=3.4.0,<4.0.0|>=4.0.0,<4.1.0|>=4.1.0,<4.2.0| |
|                   | >=4.2.0,<4.3.0|>=4.3.0,<4.4.0|>=4.4.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.56|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.50|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.23|>=8.0.0,<8.1.0|>=8.1.0,<8.1.11                  |
| Reported at       | 2026-11-04T10:45:07+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-foundation                                                          |
| Severity          | low                                                                              |
| CVE               | CVE-2026-135801                                                                  |
| Title             | CVE-2026-135801: Path Rules Enforced in Front of PHP Can Be Bypassed by          |
|                   | Appending the Path to the Script Name                                            |
| URL               | https://symfony.com/cve-2026-135801                                              |
| Affected versions | >=5.4.50,<5.4.56|>=6.4.29,<6.4.50|>=7.3.7,<7.4.0|>=7.4.0,<7.4.23|>=8.0.0,<8.1.0| |
|                   | >=8.1.0,<8.1.11                                                                  |
| Reported at       | 2026-11-04T10:45:07+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-foundation                                                          |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-118514                                                                  |
| Title             | CVE-2026-118514: HEAD Requests Bypass the methods Option of                      |
|                   | security.access_control Rules and Firewalls: Incomplete Fix for CVE-2026-45075   |
| URL               | https://symfony.com/cve-2026-118514                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.56|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.50|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.23|>=8.0.0,<8.1.0|>=8.1.0,<8.1.11                  |
| Reported at       | 2026-11-04T10:45:07+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-foundation                                                          |
| Severity          | high                                                                             |
| CVE               | CVE-2026-108082                                                                  |
| Title             | CVE-2026-108082: ReDoS in HeaderUtils::split() Reachable Through the             |
|                   | Cache-Control Request Header                                                     |
| URL               | https://symfony.com/cve-2026-108082                                              |
| Affected versions | >=5.4.1,<5.4.54|>=6.0.1,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,<6.3.0|>=6.3.0,<6.4.0|>=6. |
|                   | 4.0,<6.4.46|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3.0|>=7.3.0,<7.4.0|>=7.4.0, |
|                   | <7.4.19|>=8.0.0,<8.1.0|>=8.1.0,<8.1.7                                            |
| Reported at       | 2026-09-15T08:00:00+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-kernel                                                              |
| Severity          | high                                                                             |
| CVE               | CVE-2026-149617                                                                  |
| Title             | CVE-2026-149617: HttpCache Processes ESI Tags Found in CDATA Sections, Letting   |
|                   | Clients Exhaust the Server or Inject Markup                                      |
| URL               | https://symfony.com/cve-2026-149617                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8.2.2   |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-kernel                                                              |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-149623                                                                  |
| Title             | CVE-2026-149623: Conditional Requests of a Client Make HttpCache Serve an        |
|                   | Outdated Response to Everyone                                                    |
| URL               | https://symfony.com/cve-2026-149623                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8.2.2   |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-kernel                                                              |
| Severity          | high                                                                             |
| CVE               | CVE-2026-149628                                                                  |
| Title             | CVE-2026-149628: Parameter Names That PHP Reads Differently Let Clients Change   |
|                   | URIs Signed by UriSigner                                                         |
| URL               | https://symfony.com/cve-2026-149628                                              |
| Affected versions | >=2.3.24,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5. |
|                   | 2.0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0, |
|                   | <6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53                                            |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-kernel                                                              |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-149618                                                                  |
| Title             | CVE-2026-149618: HttpCache's default_ttl Option Makes Responses Marked Private   |
|                   | Public and Serves Them to Other Clients                                          |
| URL               | https://symfony.com/cve-2026-149618                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8.2.2   |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-kernel                                                              |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-149630                                                                  |
| Title             | CVE-2026-149630: "{exception}" in Exception Messages Makes ErrorListener and     |
|                   | ErrorHandler Log the Whole Exception Once per Occurrence                         |
| URL               | https://symfony.com/cve-2026-149630                                              |
| Affected versions | >=2.3.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8.2.2   |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-kernel                                                              |
| Severity          | high                                                                             |
| CVE               | CVE-2026-133743                                                                  |
| Title             | CVE-2026-133743: Inline Fragments Let Untrusted Forwarded Headers Change the     |
|                   | URLs of asset() and absolute_url(): Incomplete Fix for CVE-2026-123339           |
| URL               | https://symfony.com/cve-2026-133743                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.57|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.51|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.24|>=8.0.0,<8.1.0|>=8.1.0,<8.1.12                  |
| Reported at       | 2026-11-25T09:12:09+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/http-kernel                                                              |
| Severity          | low                                                                              |
| CVE               | CVE-2026-123339                                                                  |
| Title             | Inline Fragments Let Untrusted Forwarded Headers Set the Host, Scheme and Port   |
|                   | of the URLs Generated for the Main Request                                       |
| URL               | https://github.com/symfony/symfony/security/advisories/GHSA-wg5q-m2ww-f3c9       |
| Affected versions | >=2.8.44,<3.0.0|>=3.4.14,<4.0.0|>=4.0.14,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>= |
|                   | 5.2.0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.56|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2. |
|                   | 0,<6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.50|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7 |
|                   | .3.0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.23|>=8.0.0,<8.1.0|>=8.1.0,<8.1.11               |
| Reported at       | 2026-11-04T10:45:07+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/mime                                                                     |
| Severity          | low                                                                              |
| CVE               | CVE-2026-149608                                                                  |
| Title             | CVE-2026-149608: DkimSigner Doesn't Sign the Headers of the Body Part, Letting   |
|                   | Recipients Change What a Signed Email Shows                                      |
| URL               | https://symfony.com/cve-2026-149608                                              |
| Affected versions | >=5.2.0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6. |
|                   | 2.0,<6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0, |
|                   | <7.3.0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8. |
|                   | 2.2                                                                              |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/mime                                                                     |
| Severity          | high                                                                             |
| CVE               | CVE-2026-149606                                                                  |
| Title             | CVE-2026-149606: Long Runs of White Space in Email Headers Make Mime Take        |
|                   | Quadratic Time                                                                   |
| URL               | https://symfony.com/cve-2026-149606                                              |
| Affected versions | >=5.4.45,<5.4.59|>=6.4.13,<6.4.53|>=7.1.6,<7.2.0|>=7.2.0,<7.3.0|>=7.3.0,<7.4.0|> |
|                   | =7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8.2.2                     |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/mime                                                                     |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-149607                                                                  |
| Title             | CVE-2026-149607: Mime Sends Emails to Another Domain When a Valid Address Has    |
|                   | Angle Brackets in Its Local Part                                                 |
| URL               | https://symfony.com/cve-2026-149607                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8.2.2   |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/mime                                                                     |
| Severity          | high                                                                             |
| CVE               | CVE-2026-149604                                                                  |
| Title             | CVE-2026-149604: Invalid UTF-8 in an Email Header Makes Mime Exhaust the Memory  |
|                   | of the Process                                                                   |
| URL               | https://symfony.com/cve-2026-149604                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8.2.2   |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/mime                                                                     |
| Severity          | high                                                                             |
| CVE               | CVE-2026-149605                                                                  |
| Title             | CVE-2026-149605: Crafted Display Names Make Mime Backtrack for Seconds When      |
|                   | Rendering an Email                                                               |
| URL               | https://symfony.com/cve-2026-149605                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8.2.2   |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/mime                                                                     |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-45070                                                                   |
| Title             | CVE-2026-45070: Email Header Injection via Non-Token Characters in Mime          |
|                   | Parameter Names                                                                  |
| URL               | https://symfony.com/cve-2026-45070                                               |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.55|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.49|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.22|>=8.0.0,<8.1.0|>=8.1.0,<8.1.10                  |
| Reported at       | 2026-10-28T18:08:54+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/mime                                                                     |
| Severity          | high                                                                             |
| CVE               | CVE-2026-45067                                                                   |
| Title             | CVE-2026-45067: Email Header / SMTP Command Injection via CRLF in                |
|                   | Symfony\Component\Mime\Address                                                   |
| URL               | https://symfony.com/cve-2026-45067                                               |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.52|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.40|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.12|>=8.0.0,<8.0.12                                 |
| Reported at       | 2026-05-20T08:00:00+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/polyfill-intl-idn                                                        |
| Severity          | low                                                                              |
| CVE               | CVE-2026-46644                                                                   |
| Title             | CVE-2026-46644: symfony/polyfill-intl-idn accepts xn-- labels whose Punycode     |
|                   | payload decodes to ASCII-only: insecure equivalence                              |
| URL               | https://symfony.com/cve-2026-46644                                               |
| Affected versions | >=1.17.1,<1.38.1                                                                 |
| Reported at       | 2026-05-26T08:00:00+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/process                                                                  |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-24739                                                                   |
| Title             | Incorrect argument escaping under MSYS2/Git Bash on Windows can lead to          |
|                   | destructive file operations                                                      |
| URL               | https://github.com/symfony/symfony/security/advisories/GHSA-r39x-jcww-82v6       |
| Affected versions | <5.4.51|>=6.4,<6.4.33|>=7.3,<7.3.11|>=7.4,<7.4.5|>=8.0,<8.0.5                    |
| Reported at       | 2026-01-28T10:12:17+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/routing                                                                  |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-149620                                                                  |
| Title             | CVE-2026-149620: Localized Routes Spelled With {!_locale} Match Any Locale,      |
|                   | Bypassing access_control Rules                                                   |
| URL               | https://symfony.com/cve-2026-149620                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8.2.2   |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/routing                                                                  |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-149619                                                                  |
| Title             | CVE-2026-149619: Routes Made Only of Optional Variables Match URLs With an Empty |
|                   | First Segment, Bypassing access_control Rules                                    |
| URL               | https://symfony.com/cve-2026-149619                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8.2.2   |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/routing                                                                  |
| Severity          | low                                                                              |
| CVE               | CVE-2026-149621                                                                  |
| Title             | CVE-2026-149621: RedirectController Lets the Kept Query String Choose the Host   |
|                   | of the Redirection: Incomplete Fix for CVE-2026-133754                           |
| URL               | https://symfony.com/cve-2026-149621                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.59|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.53|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.27|>=8.0.0,<8.1.0|>=8.1.0,<8.1.15|>=8.2.0,<8.2.2   |
| Reported at       | 2026-12-16T08:12:16+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/routing                                                                  |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-133746                                                                  |
| Title             | CVE-2026-133746: UrlGenerator Can Still Generate URLs to Another Host:           |
|                   | Incomplete Fix for CVE-2026-45065                                                |
| URL               | https://symfony.com/cve-2026-133746                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.57|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.51|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.24|>=8.0.0,<8.1.0|>=8.1.0,<8.1.12                  |
| Reported at       | 2026-11-25T09:12:09+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/routing                                                                  |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-133754                                                                  |
| Title             | CVE-2026-133754: UrlGenerator Lets Host Placeholder Values Send Generated URLs   |
|                   | to Another Host                                                                  |
| URL               | https://symfony.com/cve-2026-133754                                              |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.57|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.51|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.24|>=8.0.0,<8.1.0|>=8.1.0,<8.1.12                  |
| Reported at       | 2026-11-25T09:12:09+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/routing                                                                  |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-118516                                                                  |
| Title             | CVE-2026-118516: Host Placeholders Can Match the Start of the Path in Compiled   |
|                   | URL Matchers, Bypassing Path-Based Access Control                                |
| URL               | https://symfony.com/cve-2026-118516                                              |
| Affected versions | >=4.1.0,<4.2.0|>=4.2.0,<4.3.0|>=4.3.0,<4.4.0|>=4.4.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1 |
|                   | .0,<5.2.0|>=5.2.0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.56|>=6.0.0,<6.1.0|>=6.1.0,< |
|                   | 6.2.0|>=6.2.0,<6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.50|>=7.0.0,<7.1.0|>=7.1.0,<7.2. |
|                   | 0|>=7.2.0,<7.3.0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.23|>=8.0.0,<8.1.0|>=8.1.0,<8.1.11   |
| Reported at       | 2026-11-04T10:45:07+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/routing                                                                  |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-48784                                                                   |
| Title             | CVE-2026-48784: UrlGenerator Dot-Segment Encoding Skips Every Other Chained      |
|                   | `../` or `./` → Generated URL Collapses Off-Route Under RFC 3986 Normalization   |
| URL               | https://symfony.com/cve-2026-48784                                               |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.53|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.41|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.13|>=8.0.0,<8.0.13                                 |
| Reported at       | 2026-05-26T08:00:00+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | symfony/routing                                                                  |
| Severity          | medium                                                                           |
| CVE               | CVE-2026-45065                                                                   |
| Title             | CVE-2026-45065: UrlGenerator Route-Requirement Bypass via Unanchored Regex       |
|                   | Alternation → Off-Site //host URL Injection                                      |
| URL               | https://symfony.com/cve-2026-45065                                               |
| Affected versions | >=2.0.0,<3.0.0|>=3.0.0,<4.0.0|>=4.0.0,<5.0.0|>=5.0.0,<5.1.0|>=5.1.0,<5.2.0|>=5.2 |
|                   | .0,<5.3.0|>=5.3.0,<5.4.0|>=5.4.0,<5.4.52|>=6.0.0,<6.1.0|>=6.1.0,<6.2.0|>=6.2.0,< |
|                   | 6.3.0|>=6.3.0,<6.4.0|>=6.4.0,<6.4.40|>=7.0.0,<7.1.0|>=7.1.0,<7.2.0|>=7.2.0,<7.3. |
|                   | 0|>=7.3.0,<7.4.0|>=7.4.0,<7.4.12|>=8.0.0,<8.0.12                                 |
| Reported at       | 2026-05-20T08:00:00+00:00                                                        |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | vlucas/phpdotenv                                                                 |
| Severity          | low                                                                              |
| CVE               | NO CVE                                                                           |
| Title             | Multiline values can consume excessive CPU time in vlucas/phpdotenv              |
| URL               | https://github.com/phpdotenv/phpdotenv/security/advisories/GHSA-v37r-475v-c294   |
| Affected versions | >=3.0.0,<5.8.1                                                                   |
| Reported at       | 2026-11-23T00:54:05+00:00                                                        |
| Advisory ID       | PKSA-z26z-pvg7-6wn1                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | vlucas/phpdotenv                                                                 |
| Severity          | low                                                                              |
| CVE               | NO CVE                                                                           |
| Title             | Nested variable references can consume excessive CPU time in vlucas/phpdotenv    |
| URL               | https://github.com/phpdotenv/phpdotenv/security/advisories/GHSA-3jfq-76j9-qmgg   |
| Affected versions | >=4.0.0,<5.8.1                                                                   |
| Reported at       | 2026-11-23T00:54:00+00:00                                                        |
| Advisory ID       | PKSA-w814-cy5q-nwjc                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | vlucas/phpdotenv                                                                 |
| Severity          | low                                                                              |
| CVE               | NO CVE                                                                           |
| Title             | Large or crafted values can consume excessive CPU time in vlucas/phpdotenv       |
| URL               | https://github.com/phpdotenv/phpdotenv/security/advisories/GHSA-cj75-hrg2-rf88   |
| Affected versions | >=2.6.0,<3.0.0|>=3.3.0,<5.7.0                                                    |
| Reported at       | 2026-11-23T00:36:36+00:00                                                        |
| Advisory ID       | PKSA-z72b-191g-gkwd                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | vlucas/phpdotenv                                                                 |
| Severity          | medium                                                                           |
| CVE               | NO CVE                                                                           |
| Title             | Invalid UTF-8 in a variable name can crash PHP in vlucas/phpdotenv               |
| URL               | https://github.com/phpdotenv/phpdotenv/security/advisories/GHSA-9wq6-fmxc-f5rf   |
| Affected versions | >=5.5.0,<5.7.0                                                                   |
| Reported at       | 2026-11-23T00:31:38+00:00                                                        |
| Advisory ID       | PKSA-p46d-v8yb-vzz1                                                              |
+-------------------+----------------------------------------------------------------------------------+
+-------------------+----------------------------------------------------------------------------------+
| Package           | yajra/laravel-datatables-oracle                                                  |
| Severity          | high                                                                             |
| CVE               | NO CVE                                                                           |
| Title             | SQL injection in Laravel DataTables nulls-last ordering                          |
| URL               | https://github.com/yajra/laravel-datatables/security/advisories/GHSA-gqm7-fq99-9 |
|                   | hmm                                                                              |
| Affected versions | >=7.0.0,<10.11.6|>=11.0.0,<11.1.8|>=12.0.0,<12.7.1|>=13.0.0,<13.1.0              |
| Reported at       | 2026-11-28T03:15:24+00:00                                                        |
| Advisory ID       | PKSA-pnkn-4h2s-yz8q                                                              |
+-------------------+----------------------------------------------------------------------------------+
Found 3 abandoned packages:
+-------------------------+----------------------------------------------------------------------------------+
| Abandoned Package       | Suggested Replacement                                                            |
+-------------------------+----------------------------------------------------------------------------------+
| fruitcake/laravel-cors  | none                                                                             |
| swiftmailer/swiftmailer | symfony/mailer                                                                   |
| laravelcollective/html  | spatie/laravel-html                                                              |
+-------------------------+----------------------------------------------------------------------------------+
-bash-4.2$
