-- Issue 11 copy corrections for the CMS-managed pages.
-- Apply once to each site's configured database.

UPDATE pagecontents p
JOIN links l ON l.link_id = p.link_id
SET p.link_contents = REPLACE(
    REPLACE(p.link_contents, 'aprocedure', 'a procedure'),
    'trained OR assistants such a way',
    'trained OR assistants in such a way'
)
WHERE l.short_url = 'training-courses'
  AND (p.link_contents LIKE '%aprocedure%' OR p.link_contents LIKE '%trained OR assistants such a way%');

UPDATE pagecontents p
JOIN links l ON l.link_id = p.link_id
SET p.link_contents = REPLACE(
    REPLACE(
        REPLACE(
            REPLACE(
                REPLACE(
                    REPLACE(
                        REPLACE(
                            REPLACE(p.link_contents, 'eminentfaculty', 'eminent faculty'),
                            'vastnumber', 'vast number'
                        ),
                        'everyparticipant', 'every participant'
                    ),
                    'one-on-onetime', 'one-on-one time'
                ),
                'givento', 'given to'
            ),
            'themaccording', 'them according'
        ),
        'learning.Hand-picked', 'learning. Hand-picked'
    ),
    'top-notchexperts', 'top-notch experts'
)
WHERE l.short_url = 'our-faculty'
  AND (p.link_contents LIKE '%eminentfaculty%' OR p.link_contents LIKE '%vastnumber%'
    OR p.link_contents LIKE '%everyparticipant%' OR p.link_contents LIKE '%one-on-onetime%'
    OR p.link_contents LIKE '%givento%' OR p.link_contents LIKE '%themaccording%'
    OR p.link_contents LIKE '%learning.Hand-picked%' OR p.link_contents LIKE '%top-notchexperts%');

UPDATE pagecontents p
JOIN links l ON l.link_id = p.link_id
SET p.link_contents = REPLACE(p.link_contents, 'history of Buddhism in india', 'history of Buddhism in India')
WHERE l.short_url = 'travelling-to-the-center'
  AND p.link_contents LIKE '%history of Buddhism in india%';
