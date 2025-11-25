# Pushing changes to a remote

1. Add your remote once (replace `<remote>` with a short name and `<url>` with your repository URL):
   ```bash
   git remote add <remote> <url>
   ```
2. Push the current branch to that remote (creates the branch if it does not exist):
   ```bash
   git push -u <remote> $(git branch --show-current)
   ```
3. On subsequent pushes from the same branch, you can use the shorter form:
   ```bash
   git push
   ```

> Tip: run `git remote -v` to confirm the configured remotes.
