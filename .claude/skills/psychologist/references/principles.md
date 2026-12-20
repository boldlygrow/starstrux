# Principles

The tests the psychologist applies to every element. The first section is the
starting set, drawn from how the best product teams (Stripe, Linear, Vercel,
Framer) build working screens. The second is what the products' own
decisions have taught, and it grows as the person adopts principles from the
ledger. A principle here is applied without asking, in every product built
on Starstrux unless it names one; only exceptions are put to the person.

## Starting set

1. **One page, one job.** A page has a main job and at most one or two
   secondary ones. Anything serving a third job belongs on another page.
2. **A number has to lead to an action.** Show a figure only when a person
   would do something different because of it, and make it a link to where
   they'd do it. A count of things that are fine is decoration.
3. **Problems first, totals later.** On a working screen, what needs
   attention outranks what's going well. "4 failing" beats "42 total".
4. **Don't repeat the navigation.** A card whose only purpose is to link to
   a section the sidebar already links to is clutter.
5. **Don't show the same fact twice.** If a stat tile and a table say the
   same thing, keep the one people act from.
6. **Empty means hidden, or a reason.** A section with nothing in it either
   disappears or says why it's empty and what to do. It never sits there
   showing a blank frame.
7. **One primary action.** A page has at most one filled button: the thing
   people most often come to start. Other actions go in a menu or become
   quieter buttons.
8. **Detail is one click away, not on the surface.** Lists show enough to
   choose a row; the row's page shows the rest.
9. **Audience before completeness.** If only one role needs an element,
   show it to that role (or on that role's page), not to everyone.
10. **The first screen is for the job.** Whatever the main job needs fits
    above the fold at 1440×900; the rest can scroll.

## Learned from the products' decisions

Adopted principles go here, each with the product and pages that taught it,
and the date.

1. **A card's description is one short line: what the card shows, or its
   current state.** "2 checks need someone", "Last backup 2026-12-19 02:04
   UTC". Schedules, policies and explanations go in the card's body.
   (SiloStack, the Backups card, 2026-12-19. Also in [[design-language]]'s
   Opinions.)
