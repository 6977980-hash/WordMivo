#!/usr/bin/env python3
"""Remove offensive text from definitions.tsv. Run after changing blocklist.txt or rebuilding the file:

    python3 data/clean_definitions.py

- a sense labelled as a slur or obscene term, or that contains a blocked word, is dropped;
- an example that contains a blocked word is dropped, its definition stays;
- blocked synonyms are dropped, and where a sense was dropped so are synonyms that are
  themselves labelled as slurs (their only link to the word was that sense);
- lines for blocked words, and lines with no meaning left, are dropped.
"""
import os
import re

DIR = os.path.dirname(os.path.abspath(__file__))
TSV = os.path.join(DIR, 'definitions.tsv')

# Keep in step with TEXT_ALLOWED in includes/helpers.php.
TEXT_ALLOWED = {'jew', 'jews', 'homo', 'cum', 'chink', 'chinks', 'horny', 'retard', 'retards', 'prick', 'pricks'}
LABEL = re.compile(
    r'ethnic slur|\boffensive (?:term|name)s?\b|\bderogatory term used\b|\bobscene (?:term|word)s? for\b'
    r'|\bvulgar slang for\b|\bdisparaging term for (?:an Asian|a British)|\banal copulation\b', re.I)

with open(os.path.join(DIR, 'blocklist.txt'), encoding='utf-8') as fh:
    BLOCKED = {l.strip().lower() for l in fh if l.strip() and not l.startswith('#')}
TEXT_BLOCKED = BLOCKED - TEXT_ALLOWED


def has_blocked(text):
    return any(t in TEXT_BLOCKED for t in re.findall(r'[a-z]+', text.lower()))


def main():
    with open(TSV, encoding='utf-8') as fh:
        lines = [l.rstrip('\n').split('\t') for l in fh if l.strip()]
    labelled = {p[0] for p in lines if any(LABEL.search(g) for g in p[1:] if not g.startswith(('=', 's:')))}
    out, stats = [], {'lines': 0, 'senses': 0, 'examples': 0, 'synonyms': 0}
    dropped = set()
    kept = []
    for parts in lines:
        word, groups = parts[0], parts[1:]
        if word in BLOCKED:
            stats['lines'] += 1
            dropped.add(word)
            continue
        if groups[0].startswith('='):
            kept.append((word, groups))
            continue
        new, cut = [], False
        for g in groups:
            if g.startswith('s:'):
                continue
            senses = []
            for s in g[2:].split('|'):
                definition, _, example = s.partition('~')
                if LABEL.search(definition) or has_blocked(definition):
                    stats['senses'] += 1
                    cut = True
                    continue
                if example and has_blocked(example):
                    stats['examples'] += 1
                    s = definition
                senses.append(s)
            if senses:
                new.append(g[:2] + '|'.join(senses))
        if not new:
            stats['lines'] += 1
            dropped.add(word)
            continue
        for g in groups:
            if g.startswith('s:'):
                syn = g[2:].split('|')
                ok = [s for s in syn if s.lower() not in BLOCKED and not has_blocked(s) and not (cut and s in labelled)]
                stats['synonyms'] += len(syn) - len(ok)
                if ok:
                    new.append('s:' + '|'.join(ok))
        kept.append((word, new))
    for word, groups in kept:
        if groups[0].startswith('=') and groups[0][1:] in dropped:
            stats['lines'] += 1
            continue
        out.append('\t'.join([word] + groups))
    with open(TSV, 'w', encoding='utf-8', newline='\n') as fh:
        fh.write('\n'.join(out) + '\n')
    print(stats, len(out), 'lines kept')


if __name__ == '__main__':
    main()
