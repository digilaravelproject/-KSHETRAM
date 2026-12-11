#!/usr/bin/env python3
"""Compare converted screenshots with reference screenshots of the original (same viewport, fonts blocked in both).
usage: compare_shots.py REF_DIR CONV_DIR   -> prints per-image size delta and % of pixels that differ noticeably."""
import os, sys
import numpy as np
from PIL import Image
ref, conv = sys.argv[1], sys.argv[2]
for f in sorted(x for x in os.listdir(conv) if x.endswith('.png') and '-menu' not in x):
    a, b = os.path.join(ref, f), os.path.join(conv, f)
    if not os.path.exists(a): print(f, 'no reference'); continue
    A, B = Image.open(a).convert('RGB'), Image.open(b).convert('RGB')
    h = min(A.height, B.height); A2 = np.asarray(A.crop((0, 0, A.width, h))).astype(int); B2 = np.asarray(B.crop((0, 0, B.width, h))).astype(int)
    d = np.abs(A2 - B2).max(axis=2); pct = (d > 24).mean() * 100
    print('%-28s ref %dx%d conv %dx%d  height-delta=%d  differing-pixels=%.2f%%' % (f, A.width, A.height, B.width, B.height, B.height - A.height, pct))
