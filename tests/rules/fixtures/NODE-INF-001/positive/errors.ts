import { Request, Response, NextFunction } from 'express';

export function errorHandler(err: Error, req: Request, res: Response, next: NextFunction) {
  res.status(500).send(err.message);
}

export async function list(req: Request, res: Response) {
  try {
    await load();
  } catch (e) {
    res.status(500).send(e.toString());
  }
}
