function toolWorkspace() {
  return {
    status: 'Idle',
    preset: 'Balanced',
    files: [],
    text: '',
    url: '',
    a: 100,
    b: 12,
    mode: 'Standard',
    len: 'Medium',
    result: '',
    seconds: 0,
    timerRunning: false,
    get timerLabel() {
      const m = String(Math.floor(this.seconds / 60)).padStart(2, '0');
      const s = String(this.seconds % 60).padStart(2, '0');
      return m + ':' + s;
    },
    boot() {
      setInterval(() => { if (this.timerRunning) this.seconds += 1; }, 1000);
    },
    runTool() {
      this.status = 'Processing';
      setTimeout(() => {
        this.status = 'Done';
        if (this.files.length) {
          this.result = this.files.length + ' file(s) staged for PDF Splitter (' + this.preset + ')';
        } else if (this.url) {
          this.result = 'Checked ' + this.url + ' — demo snapshot OK';
        } else if (this.text) {
          this.result = 'Draft ready for PDF Splitter: ' + this.text.slice(0, 120) + (this.text.length > 120 ? '…' : '');
        } else {
          const val = (Number(this.a) || 0) * (1 + (Number(this.b) || 0) / 100);
          this.result = 'Result · ' + val.toFixed(2) + ' (' + this.mode + ')';
        }
      }, 650);
    }
  }
}