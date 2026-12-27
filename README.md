# UnleashWP Code Examples

The examples from the books in the series **UnleashWP Learn**, ready to test, adapt and extend. The book is for developers, agencies and teams who want to run WordPress in a modern, professional way. More about it at [unleash-wp.com](https://www.unleash-wp.com).

## The books

| Book | Folder |
| --- | --- |
| Vol. 1 | [volume-1](volume-1) |
| Band 2, "Themes für WordPress professionell mit KI bauen" (German) | [volume-2/de](volume-2/de), with an overview by chapter |

## Finding an example in Vol. 1

The book numbers each example as chapter and position. The files follow the same numbers:

```
volume-1/<chapter>/<position>.<ext>
```

Example 3-2 in the book (chapter 3, second example) is `volume-1/03/2.*`. Chapter 1 is the exception: its two files are named `config.yaml` and `setup.sh`.

## Finding an example in Vol. 2

Every box you can copy has a number in the book. Example 6.2 is `volume-2/de/06/2.*`. The files hold exactly the text from the book, without a licence header, so that prompts, skills and settings work right after copying.

## Requirements

The examples of Vol. 1 cover Docker, DDEV, WP-CLI, Node.js with npm, and Composer, plus the PHP, YAML, JSON and XML configuration that goes with them.

Depending on the chapter you need Docker, DDEV, WP-CLI, Node.js with npm, and Composer, plus the permissions the example needs (file system, execution, database).

## Using the examples

1. Follow the chapters in the book; each example assumes the steps before it.
2. Run them in a development environment only, never directly on a production site.
3. Adapt them to your project. Use in your own and in commercial projects is allowed.

## Found a bug?

Open an issue with the bug form, or better, fix it and open a pull request. Keep to the style of the existing examples: clean, minimal, practical, in Vol. 1 with the licence header at the top of each file. Details in [CONTRIBUTING.md](CONTRIBUTING.md).

There is no individual support for fitting the examples into your own project.

## Licence

GNU GPL v3.0, see [LICENSE](LICENSE) or <https://www.gnu.org/licenses/gpl-3.0.txt>. Free to use, change and pass on, also commercially. The examples come without any warranty or liability: we are not responsible for damage, data loss or other issues caused by using them.
