# Contributing to Secret Republic V3

Thanks for having a look! Pull requests are welcome, whether they fix a bug, balance the game, improve the
docs, translate a page or add a mission. Skills, abilities and tutorial steps are PHP files in
`includes/constants/`, and missions are built in the
[mission designer](https://nenuadrian.github.io/secret-republic-browser-based-cyber-security-rpg-v3/admin/mission-designer/)
and ship as rows of `includes/install/DB.sql`.
[Game content](https://nenuadrian.github.io/secret-republic-browser-based-cyber-security-rpg-v3/development/game-content/)
explains both.

## Set it up

```bash
git clone https://github.com/nenuadrian/secret-republic-browser-based-cyber-security-rpg-v3.git
cd secret-republic-browser-based-cyber-security-rpg-v3
composer install
docker compose up -d --build --wait
```

The game is then at http://localhost:8080, where the first page creates your admin account.
[Architecture](https://nenuadrian.github.io/secret-republic-browser-based-cyber-security-rpg-v3/development/architecture/) says where things are in the code.

## Open the pull request

1. Fork the repository and create a branch.
2. Run `./test.sh`, and for a change to the setup, Docker or a page also the
   [smoke test](https://nenuadrian.github.io/secret-republic-browser-based-cyber-security-rpg-v3/development/testing/#end-to-end-smoke-test).
3. Open the pull request against `master`, and say what changed and how you tried it.

The [guidelines](https://nenuadrian.github.io/secret-republic-browser-based-cyber-security-rpg-v3/development/contributing/#guidelines) cover the version of PHP, the container for
shared state, and the schema, which has to work on both MySQL and SQLite.

Once your pull request is merged, your name goes into the [list of contributors](README.md#contributors).
The code is under the [MIT license](LICENSE), and your contribution goes out under it too.
