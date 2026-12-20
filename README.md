# Atom builder question type (qtype_atombuilder)

A Moodle question type where students tap to build the Bohr diagram or the orbital diagram of an atom or ion. The diagram is marked automatically, and the hints say what to fix.

## Writing a question

Each line of **Atoms** is one version of the question. Every student gets one line.

```
Na
Na-23
Al^3+
Cl-35^-
```

- `Na` is a sodium atom; `Na-23` gives the mass number too. `Al^3+` is an ion.
- Text after `|` is the note.
- The right diagram is worked out from the line. Bohr diagrams go up to calcium, orbital diagrams up to krypton. Chromium and copper atoms are left out, because they don't follow the filling order.
- In the question text and the feedback, `{atom}`, `{name}`, `{symbol}`, `{protons}`, `{neutrons}`, `{electrons}`, `{shells}`, `{configuration}` and `{note}` are filled in.

## Settings

- **Diagram**: Bohr diagram or orbital diagram.
- **Ask for protons and neutrons**: students also type the number of protons (p⁺) and neutrons (n⁰). Each is worth 20% of the mark, and the electrons 60%. Every atom then needs its mass number.
- **Partial credit**: the protons, the neutrons and the electrons are marked separately. The electrons are always all or nothing.
- **Show the electron count**: show how many electrons have been placed while the student works.
- **Show hints**: after an attempt, say what is wrong, without giving the numbers.

Everything works by tapping, so it suits tablets. Strings are in English, Spanish and Mexican Spanish.

## Requirements

Moodle 5.2 or later.

## Tests

`php tests/run_standalone.php` runs the checks without Moodle. The PHPUnit suite is `qtype_atombuilder_testsuite`.

## License

GNU GPL v3 or later.
