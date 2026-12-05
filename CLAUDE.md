# Instruktioner til Claude

## Git-workflow
- Når en ændring er committet og pushet til arbejdsbranchen, skal Claude **altid oprette en pull request mod `main` og merge den automatisk** uden at spørge først.
- Efter merge: tjek at deploy-workflowen ("Deploy to Nordicway") kører og lykkes.

## Deployment
- Merge til `main` deployer via FTP til `public_html/Web/Test/` (maybe.dk/Web/Test/).
- Nye mapper oprettet via FTP kan få rettigheder 700 og skal være 755, ellers giver serveren 404.
